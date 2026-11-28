<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\Event;
use App\Models\Sermon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChurchApiController extends Controller
{
    public function index(Request $request)
    {
        return $this->churches($request);
    }

    public function churches(Request $request)
    {
        $churches = $this->discoverableQuery()
            ->select([
                'id', 'name', 'slug', 'tagline', 'description', 'city', 'region', 'country',
                'address', 'service_times', 'logo_path', 'banner_path', 'primary_color',
                'secondary_color', 'verified_at',
            ])
            ->orderBy('name')
            ->paginate($this->perPage($request, 15));

        return response()->json($churches->through(fn (Church $church): array => $this->churchData($church)));
    }

    public function show(Church|string $church)
    {
        return response()->json($this->churchData($this->resolveChurch($church)));
    }

    public function sermons(Request $request, Church|string|null $church = null)
    {
        $query = Sermon::withoutGlobalScope('church')
            ->published()
            ->whereIn('church_id', $this->discoverableIds())
            ->select([
                'id', 'church_id', 'title', 'slug', 'summary', 'scripture_reference',
                'format', 'category', 'published_at', 'duration_minutes', 'thumbnail_path',
                'media_url',
            ]);

        if ($church !== null) {
            $query->where('church_id', $this->resolveChurch($church)->id);
        }

        $sermons = $query->latest('published_at')->paginate($this->perPage($request, 15));

        return response()->json($sermons->through(fn (Sermon $sermon): array => $this->sermonData($sermon)));
    }

    public function sermon(Church|string $church, Sermon|string $sermon)
    {
        $target = $this->resolveChurch($church);

        $sermon = Sermon::withoutGlobalScope('church')
            ->published()
            ->where('church_id', $target->id)
            ->when($sermon instanceof Sermon, fn (Builder $query) => $query->whereKey($sermon->getKey()))
            ->when(! $sermon instanceof Sermon, fn (Builder $query) => $query->where('slug', trim($sermon)))
            ->firstOrFail();

        return response()->json($this->sermonData($sermon, true));
    }

    public function events(Request $request, Church|string|null $church = null)
    {
        $query = Event::withoutGlobalScope('church')
            ->whereIn('church_id', $this->discoverableIds())
            ->whereIn('status', ['scheduled', 'published'])
            ->where('starts_at', '>=', now())
            ->select([
                'id', 'church_id', 'title', 'slug', 'description', 'category',
                'starts_at', 'ends_at', 'location', 'is_online', 'status',
            ]);

        if ($church !== null) {
            $query->where('church_id', $this->resolveChurch($church)->id);
        }

        $events = $query->orderBy('starts_at')->paginate($this->perPage($request, 15));

        return response()->json($events->through(fn (Event $event): array => $this->eventData($event)));
    }

    public function event(Church|string $church, Event|string $event)
    {
        $target = $this->resolveChurch($church);

        $event = Event::withoutGlobalScope('church')
            ->where('church_id', $target->id)
            ->whereIn('status', ['scheduled', 'published'])
            ->where('starts_at', '>=', now())
            ->when($event instanceof Event, fn (Builder $query) => $query->whereKey($event->getKey()))
            ->when(! $event instanceof Event, fn (Builder $query) => $query->where('slug', trim($event)))
            ->firstOrFail();

        return response()->json($this->eventData($event));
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

    protected function discoverableIds(): array
    {
        return $this->discoverableQuery()->pluck('id')->all();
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

    protected function perPage(Request $request, int $default): int
    {
        return min(50, max(1, (int) $request->query('per_page', $default)));
    }

    protected function churchData(Church $church): array
    {
        return [
            'id' => $church->id,
            'name' => $church->name,
            'slug' => $church->slug,
            'tagline' => $church->tagline,
            'description' => $church->description,
            'city' => $church->city,
            'region' => $church->region,
            'country' => $church->country,
            'address' => $church->address,
            'service_times' => $church->service_times,
            'logo_path' => $church->logo_path,
            'banner_path' => $church->banner_path,
            'primary_color' => $church->primary_color,
            'secondary_color' => $church->secondary_color,
            'verified_at' => optional($church->verified_at)->toISOString(),
        ];
    }

    protected function sermonData(Sermon $sermon, bool $detail = false): array
    {
        $data = [
            'id' => $sermon->id,
            'church_id' => $sermon->church_id,
            'title' => $sermon->title,
            'slug' => $sermon->slug,
            'summary' => $sermon->summary,
            'scripture_reference' => $sermon->scripture_reference,
            'format' => $sermon->format,
            'category' => $sermon->category,
            'published_at' => optional($sermon->published_at)->toISOString(),
            'duration_minutes' => $sermon->duration_minutes,
            'thumbnail_path' => $sermon->thumbnail_path,
            'media_url' => $sermon->media_url && Str::startsWith($sermon->media_url, ['http://', 'https://', '/'])
                ? $sermon->media_url
                : null,
        ];

        if ($detail) {
            $data['body'] = $sermon->body;
        }

        return $data;
    }

    protected function eventData(Event $event): array
    {
        return [
            'id' => $event->id,
            'church_id' => $event->church_id,
            'title' => $event->title,
            'slug' => $event->slug,
            'description' => $event->description,
            'category' => $event->category,
            'starts_at' => optional($event->starts_at)->toISOString(),
            'ends_at' => optional($event->ends_at)->toISOString(),
            'location' => $event->location,
            'is_online' => (bool) $event->is_online,
            'status' => $event->status,
        ];
    }
}
