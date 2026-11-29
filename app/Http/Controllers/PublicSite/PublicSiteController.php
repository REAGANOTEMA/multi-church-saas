<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Church;
use App\Models\Event;
use App\Models\Message;
use App\Models\PrayerRequest;
use App\Models\Sermon;
use App\Models\Testimony;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicSiteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $churches = $this->discoverableQuery()
            ->select([
                'id', 'name', 'slug', 'tagline', 'description', 'city', 'region', 'country',
                'address', 'service_times', 'logo_path', 'banner_path', 'primary_color',
                'secondary_color', 'verified_at',
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('city', 'like', $term)
                        ->orWhere('region', 'like', $term)
                        ->orWhere('country', 'like', $term)
                        ->orWhere('address', 'like', $term)
                        ->orWhere('tagline', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('vision', 'like', $term)
                        ->orWhere('mission', 'like', $term);
                });
            })
            ->orderBy('name')
            ->paginate($this->perPage($request, 12))
            ->withQueryString();

        return view('public-site.index', [
            'churches' => $churches,
            'search' => $search,
            'identity' => $this->identity(),
        ]);
    }

    public function show(Church|string $church)
    {
        $church = $this->resolveChurch($church);

        $sermons = Sermon::forChurch($church->id)
            ->published()
            ->select([
                'id', 'church_id', 'title', 'slug', 'summary', 'scripture_reference',
                'format', 'category', 'published_at', 'duration_minutes', 'thumbnail_path',
            ])
            ->latest('published_at')
            ->limit(6)
            ->get();

        $events = Event::forChurch($church->id)
            ->select([
                'id', 'church_id', 'title', 'slug', 'description', 'category',
                'starts_at', 'ends_at', 'location', 'is_online', 'status',
            ])
            ->whereIn('status', ['scheduled', 'published'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(6)
            ->get();

        $testimonies = Testimony::forChurch($church->id)
            ->select(['id', 'title', 'body', 'scripture_reference', 'approved_at'])
            ->where('is_public', true)
            ->where('status', 'approved')
            ->latest('approved_at')
            ->limit(3)
            ->get();

        return view('public-site.church', [
            'church' => $church,
            'sermons' => $sermons,
            'events' => $events,
            'testimonies' => $testimonies,
            'identity' => $this->identity(),
        ]);
    }

    public function sermon(Church|string $church, Sermon|string $sermon)
    {
        $church = $this->resolveChurch($church);
        $sermon = $this->resolveSermon($church, $sermon);

        $related = Sermon::forChurch($church->id)
            ->published()
            ->select([
                'id', 'church_id', 'title', 'slug', 'summary', 'scripture_reference',
                'published_at', 'duration_minutes',
            ])
            ->where('id', '!=', $sermon->getKey())
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public-site.sermon', [
            'church' => $church,
            'sermon' => $sermon,
            'sermons' => $related,
            'identity' => $this->identity(),
        ]);
    }

    public function event(Church|string $church, Event|string $event)
    {
        $church = $this->resolveChurch($church);
        $event = $this->resolveEvent($church, $event);

        return view('public-site.event', [
            'church' => $church,
            'event' => $event,
            'identity' => $this->identity(),
        ]);
    }

    protected function discoverableQuery(): Builder
    {
        return Church::query()
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->whereHas('subscriptions', function (Builder $query): void {
                $query->whereIn('status', ['trial', 'active', 'grace'])
                    ->where(function (Builder $query): void {
                        $query->whereNull('ends_at')
                            ->orWhere('ends_at', '>=', now())
                            ->orWhere(function (Builder $query): void {
                                $query->whereNotNull('grace_until')
                                    ->where('grace_until', '>=', now());
                            });
                    });
            });
    }

    protected function resolveChurch(Church|string $church): Church
    {
        if ($church instanceof Church) {
            return $this->discoverableQuery()->whereKey($church->getKey())->firstOrFail();
        }

        $value = trim($church);

        return $this->discoverableQuery()
            ->where(function (Builder $query) use ($value): void {
                $query->where('slug', $value)
                    ->orWhere('custom_domain', $value);

                if (is_numeric($value)) {
                    $query->orWhere('id', (int) $value);
                }
            })
            ->firstOrFail();
    }

    protected function resolveSermon(Church $church, Sermon|string $sermon): Sermon
    {
        $query = Sermon::forChurch($church->id)->published();

        if ($sermon instanceof Sermon) {
            return $query->whereKey($sermon->getKey())->firstOrFail();
        }

        return $query->where('slug', trim($sermon))->firstOrFail();
    }

    protected function resolveEvent(Church $church, Event|string $event): Event
    {
        $query = Event::forChurch($church->id)
            ->whereIn('status', ['scheduled', 'published'])
            ->where('starts_at', '>=', now());

        if ($event instanceof Event) {
            return $query->whereKey($event->getKey())->firstOrFail();
        }

        return $query->where('slug', trim($event))->firstOrFail();
    }

    protected function perPage(Request $request, int $default): int
    {
        return min(50, max(1, (int) $request->query('per_page', $default)));
    }

    protected function identity(): array
    {
        $scripture = config('kingdom.scriptures.unity', ['', '']);

        return [
            'name' => (string) config('kingdom.name', 'KINGDOM CONNECT'),
            'tagline' => (string) config('kingdom.tagline', ''),
            'developer' => (string) config('kingdom.developer', ''),
            'developer_url' => (string) config('kingdom.developer_url', ''),
            'developer_phone' => (string) config('kingdom.developer_phone', ''),
            'scripture' => [
                'reference' => (string) ($scripture[0] ?? ''),
                'text' => (string) ($scripture[1] ?? ''),
            ],
        ];
    }

    protected function publicInbox(Church $church): User
    {
        return app(TenantContext::class)->forChurch($church, function () use ($church): User {
            return User::withTrashed()->firstOrCreate(
                [
                    'church_id' => $church->id,
                    'email' => 'public-inbox-'.$church->id.'@kingdomconnect.invalid',
                ],
                [
                    'name' => 'Public Inbox',
                    'password' => Str::random(64),
                    'status' => 'active',
                    'locale' => $church->locale ?: 'en',
                    'timezone' => $church->timezone ?: 'Africa/Kampala',
                ]
            );
        });
    }

    protected function contactConversation(Church $church, User $inbox): Conversation
    {
        return app(TenantContext::class)->forChurch($church, function () use ($church, $inbox): Conversation {
            $conversation = Conversation::withoutGlobalScope('church')->firstOrCreate(
                [
                    'church_id' => $church->id,
                    'type' => 'public_contact',
                    'subject' => 'Website enquiries',
                    'created_by' => $inbox->id,
                ],
                ['is_confidential' => true]
            );

            ConversationParticipant::withoutGlobalScope('church')->firstOrCreate(
                [
                    'church_id' => $church->id,
                    'conversation_id' => $conversation->id,
                    'user_id' => $inbox->id,
                ],
                ['role' => 'owner', 'joined_at' => now()]
            );

            return $conversation;
        });
    }

    protected function clean(string $value): string
    {
        return trim(strip_tags($value));
    }
}
