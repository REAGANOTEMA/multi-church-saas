<x-app-layout title="Audit logs">
    <x-ui.page-hero eyebrow="System" title="Audit logs" subtitle="Platform and tenant actions recorded for accountability.">
        <form method="GET" class="mt-5 flex flex-wrap gap-3">
            <input name="action" value="{{ $filters['action'] ?? '' }}" placeholder="Action" class="rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
            <input name="church_id" value="{{ $filters['church_id'] ?? '' }}" placeholder="Church ID" class="rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
            <x-button type="submit" size="sm">Filter</x-button>
        </form>
    </x-ui.page-hero>
    <x-card class="mt-8" title="Recent activity" eyebrow="Audit trail" :padded="false">
        @if($logs->count())
            <x-table :columns="['Time','Church','User','Action','Subject']" caption="Audit logs">
                @foreach($logs as $log)
                    <tr class="hover:bg-parchment/30">
                        <td class="px-3 py-3 text-xs text-ink/60">{{ optional($log->created_at)->format('j M Y H:i:s') }}</td>
                        <td class="px-3 py-3 text-sm">{{ $log->church_id ?? '-' }}</td>
                        <td class="px-3 py-3 text-sm">{{ $log->user_id ?? '-' }}</td>
                        <td class="px-3 py-3 text-sm font-medium text-navy">{{ $log->action }}</td>
                        <td class="px-3 py-3 text-xs text-ink/60">{{ class_basename((string)$log->subject_type) }} #{{ $log->subject_id }}</td>
                    </tr>
                @endforeach
            </x-table>
            <div class="border-t border-navy/10 px-5 py-4">{{ $logs->links() }}</div>
        @else
            <div class="p-6"><x-ui.empty-state title="No audit logs" message="Actions will appear here as the system records them." /></div>
        @endif
    </x-card>
</x-app-layout>
