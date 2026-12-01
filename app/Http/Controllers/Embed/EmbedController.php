<?php

namespace App\Http\Controllers\Embed;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicContactMessage;
use App\Http\Requests\StorePublicPrayerRequest;
use App\Models\Church;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Message;
use App\Models\PrayerRequest;
use App\Models\Sermon;
use App\Models\User;
use App\Services\PaymentManager;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmbedController extends Controller
{
    public function giving(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        return view('embed.giving', $this->baseData($church, 'giving'));
    }

    public function events(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $events = Event::forChurch($church->id)
            ->select(['id', 'church_id', 'title', 'slug', 'description', 'category', 'starts_at', 'ends_at', 'location', 'is_online', 'is_paid', 'price', 'currency', 'capacity', 'status'])
            ->whereIn('status', ['scheduled', 'published'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(12)
            ->get();
        return view('embed.events', array_merge($this->baseData($church, 'events'), ['events' => $events]));
    }

    public function sermons(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $sermons = Sermon::forChurch($church->id)->published()
            ->select(['id', 'church_id', 'title', 'slug', 'summary', 'scripture_reference', 'format', 'published_at', 'duration_minutes', 'thumbnail_path'])
            ->latest('published_at')->limit(12)->get();
        return view('embed.sermons', array_merge($this->baseData($church, 'sermons'), ['sermons' => $sermons]));
    }

    public function prayer(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        return view('embed.prayer', $this->baseData($church, 'prayer'));
    }

    public function contact(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        return view('embed.contact', $this->baseData($church, 'contact'));
    }

    public function storeGiving(Request $request, Church|string $church, PaymentManager $payments)
    {
        $church = $this->resolveChurch($church);
        $this->validateEmbedToken($request, $church, 'giving');

        $data = $request->validate([
            'donor_name' => ['required', 'string', 'max:191'],
            'donor_email' => ['nullable', 'email', 'max:191'],
            'donor_phone' => ['nullable', 'string', 'max:50'],
            'category' => ['required', 'string', Rule::in(['tithe', 'offering', 'thanksgiving', 'project', 'mission', 'welfare', 'other'])],
            'amount' => ['required', 'numeric', 'min:1'],
            'currency' => ['required', 'string', Rule::in(config('kingdom.currencies', ['UGX']))],
            'payment_method' => ['required', 'string', 'max:50'],
            'is_anonymous' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'website' => ['sometimes', 'prohibited'],
            'embed_token' => ['required', 'string'],
        ]);

        $data['church_id'] = $church->id;
        $data['is_anonymous'] = $request->boolean('is_anonymous');

        $result = app(TenantContext::class)->forChurch($church, fn () => $payments->chargeGiving($data));

        if ($result['successful']) {
            $receipt = $result['giving']?->receipt_no ? ' Receipt: '.$result['giving']->receipt_no : '';
            return back()->with('status', 'Thank you. Your giving was received successfully.'.$receipt);
        }
        if ($result['pending']) {
            return back()->with('status', 'Your giving was submitted and is pending payment confirmation.');
        }
        return back()->withInput()->withErrors(['amount' => 'Payment could not be completed. Please try again or contact the church.']);
    }

    public function storeEventRegistration(Request $request, Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $this->validateEmbedToken($request, $church, 'events');

        $data = $request->validate([
            'event_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'website' => ['sometimes', 'prohibited'],
            'embed_token' => ['required', 'string'],
        ]);

        $event = Event::forChurch($church->id)->whereKey($data['event_id'])
            ->whereIn('status', ['scheduled', 'published'])->where('starts_at', '>=', now())->firstOrFail();

        try {
            app(TenantContext::class)->forChurch($church, function () use ($church, $event, $data): void {
                DB::transaction(function () use ($church, $event, $data): void {
                    $locked = Event::withoutGlobalScope('church')->where('church_id', $church->id)->lockForUpdate()->findOrFail($event->id);
                    if ($locked->capacity) {
                        $count = EventRegistration::withoutGlobalScope('church')->where('church_id', $church->id)
                            ->where('event_id', $locked->id)->whereNotIn('status', ['cancelled'])->count();
                        if ($count >= $locked->capacity) abort(422, 'This event is full.');
                    }
                    $exists = EventRegistration::withoutGlobalScope('church')->where('church_id', $church->id)->where('event_id', $locked->id)
                        ->when($data['email'] ?? null, fn ($q, $email) => $q->where('email', $email))
                        ->when(!($data['email'] ?? null) && ($data['phone'] ?? null), fn ($q) => $q->where('phone', $data['phone']))
                        ->exists();
                    if ($exists) abort(422, 'You are already registered for this event.');

                    EventRegistration::withoutGlobalScope('church')->create([
                        'church_id' => $church->id, 'event_id' => $locked->id, 'user_id' => null, 'member_id' => null,
                        'name' => $this->clean($data['name']),
                        'email' => isset($data['email']) ? $this->clean($data['email']) : null,
                        'phone' => isset($data['phone']) ? $this->clean($data['phone']) : null,
                        'status' => 'registered', 'payment_status' => $locked->is_paid ? 'pending' : 'not_required',
                        'notes' => isset($data['notes']) ? $this->clean($data['notes']) : null,
                    ]);
                });
            });
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return back()->withInput()->withErrors(['event_id' => $e->getMessage() ?: 'Registration could not be completed.']);
        }

        return back()->with('status', 'Registration received. The church will follow up if needed.');
    }

    public function storePrayer(StorePublicPrayerRequest $request, Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $this->validateEmbedToken($request, $church, 'prayer');
        $data = $request->validated();
        $inbox = $this->publicInbox($church);
        $body = sprintf("Requested by: %s\nEmail: %s\nPhone: %s\n\n%s", $this->clean($data['name']), $this->clean($data['email']), !empty($data['phone']) ? $this->clean($data['phone']) : 'Not provided', $this->clean($data['body']));
        app(TenantContext::class)->forChurch($church, function () use ($church, $inbox, $data, $body): void {
            PrayerRequest::withoutGlobalScope('church')->create([
                'church_id' => $church->id, 'user_id' => $inbox->id, 'member_id' => null,
                'title' => $this->clean($data['title']), 'body' => $body, 'is_confidential' => true, 'status' => 'open',
            ]);
        });
        return back()->with('status', 'Your prayer request has been received confidentially.');
    }

    public function storeContact(StorePublicContactMessage $request, Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $this->validateEmbedToken($request, $church, 'contact');
        $data = $request->validated();
        $inbox = $this->publicInbox($church);
        $conversation = $this->contactConversation($church, $inbox);
        $body = sprintf("Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\n%s", $this->clean($data['name']), $this->clean($data['email']), !empty($data['phone']) ? $this->clean($data['phone']) : 'Not provided', $this->clean($data['subject']), $this->clean($data['message']));
        app(TenantContext::class)->forChurch($church, function () use ($church, $conversation, $inbox, $body): void {
            Message::withoutGlobalScope('church')->create(['church_id' => $church->id, 'conversation_id' => $conversation->id, 'sender_id' => $inbox->id, 'body' => $body]);
        });
        return back()->with('status', 'Your message has been sent to the church.');
    }

    public function script(Church|string $church)
    {
        $church = $this->resolveChurch($church);
        $base = rtrim(url('/embed/'.$church->slug), '/');
        $js = "(function(){var s=document.currentScript;if(!s)return;var t=s.getAttribute('data-widget')||'giving';var a=['giving','events','sermons','prayer','contact'];if(a.indexOf(t)===-1)t='giving';var i=document.createElement('iframe');i.src='{$base}/'+t;i.width='100%';i.height=s.getAttribute('data-height')||'720';i.style.border='0';i.loading='lazy';i.title='KINGDOM CONNECT '+t;i.setAttribute('allow','payment');s.parentNode.insertBefore(i,s);})();";
        return response($js, 200, ['Content-Type' => 'application/javascript; charset=UTF-8', 'Cache-Control' => 'public, max-age=600']);
    }

    protected function baseData(Church $church, string $type): array
    {
        return [
            'church' => $church,
            'embedType' => $type,
            'embedToken' => $this->makeEmbedToken($church, $type),
            'identity' => ['name' => (string) config('kingdom.name', 'KINGDOM CONNECT'), 'tagline' => (string) config('kingdom.tagline', '')],
        ];
    }

    protected function makeEmbedToken(Church $church, string $type): string
    {
        $ttl = max(5, (int) config('kingdom.embed.token_ttl_minutes', 30));
        $exp = now()->addMinutes($ttl)->timestamp;
        $payload = $church->id.'|'.$type.'|'.$exp;
        $sig = hash_hmac('sha256', $payload, $this->embedSecret());
        return rtrim(strtr(base64_encode($payload.'|'.$sig), '+/', '-_'), '=');
    }

    protected function validateEmbedToken(Request $request, Church $church, string $type): void
    {
        $token = (string) $request->input('embed_token', '');
        abort_unless($token !== '', 422, 'Invalid embed token.');
        $decoded = base64_decode(strtr($token, '-_', '+/'), true);
        abort_unless($decoded !== false, 422, 'Invalid embed token.');
        $parts = explode('|', $decoded);
        abort_unless(count($parts) === 4, 422, 'Invalid embed token.');
        [$churchId, $tokenType, $exp, $sig] = $parts;
        $payload = $churchId.'|'.$tokenType.'|'.$exp;
        $expected = hash_hmac('sha256', $payload, $this->embedSecret());
        abort_unless(hash_equals($expected, $sig), 422, 'Invalid embed token.');
        abort_unless((int) $churchId === (int) $church->id && $tokenType === $type && (int) $exp >= now()->timestamp, 422, 'Invalid or expired embed token.');
    }

    protected function embedSecret(): string { return (string) config('app.key'); }

    protected function discoverableQuery(): Builder
    {
        return Church::query()->where('status', 'active')->whereNotNull('verified_at')
            ->whereHas('subscriptions', function (Builder $query): void {
                $query->whereIn('status', ['trial', 'active', 'grace'])->where(function (Builder $query): void {
                    $query->whereNull('ends_at')->orWhere('ends_at', '>=', now())
                        ->orWhere(fn (Builder $q) => $q->whereNotNull('grace_until')->where('grace_until', '>=', now()));
                });
            });
    }

    protected function resolveChurch(Church|string $church): Church
    {
        if ($church instanceof Church) return $this->discoverableQuery()->whereKey($church->getKey())->firstOrFail();
        $value = trim((string) $church);
        return $this->discoverableQuery()->where(function (Builder $query) use ($value): void {
            $query->where('slug', $value)->orWhere('custom_domain', $value);
            if (is_numeric($value)) $query->orWhere('id', (int) $value);
        })->firstOrFail();
    }

    protected function publicInbox(Church $church): User
    {
        return app(TenantContext::class)->forChurch($church, fn () => User::withTrashed()->firstOrCreate(
            ['church_id' => $church->id, 'email' => 'public-inbox-'.$church->id.'@kingdomconnect.invalid'],
            ['name' => 'Public Inbox', 'password' => Str::random(64), 'status' => 'active', 'locale' => $church->locale ?: 'en', 'timezone' => $church->timezone ?: 'Africa/Kampala']
        ));
    }

    protected function contactConversation(Church $church, User $inbox): Conversation
    {
        return app(TenantContext::class)->forChurch($church, function () use ($church, $inbox): Conversation {
            $conversation = Conversation::withoutGlobalScope('church')->firstOrCreate(
                ['church_id' => $church->id, 'type' => 'public_contact', 'subject' => 'Website enquiries', 'created_by' => $inbox->id],
                ['is_confidential' => true]
            );
            ConversationParticipant::withoutGlobalScope('church')->firstOrCreate(
                ['church_id' => $church->id, 'conversation_id' => $conversation->id, 'user_id' => $inbox->id],
                ['role' => 'owner', 'joined_at' => now()]
            );
            return $conversation;
        });
    }

    protected function clean(string $value): string { return trim(strip_tags($value)); }
}
