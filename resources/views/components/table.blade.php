@props(['columns' => [], 'caption' => null, 'dense' => false])

<div {{ $attributes->merge(['class' => 'scrollbar-slim -mx-2 overflow-x-auto px-2']) }}>
    <table class="w-full min-w-[42rem] border-collapse text-left text-sm">
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        @if (count($columns) || isset($header))
            <thead>
                <tr class="border-b border-navy/15">
                    @if (count($columns))
                        @foreach ($columns as $column)
                            <th scope="col" class="whitespace-nowrap px-3 {{ $dense ? 'py-2' : 'py-3' }} text-[10px] font-semibold uppercase tracking-[0.16em] text-ink/50">{{ $column }}</th>
                        @endforeach
                    @else
                        {{ $header }}
                    @endif
                </tr>
            </thead>
        @endif

        <tbody class="divide-y divide-navy/8">{{ $slot }}</tbody>

        @if (isset($footer))
            <tfoot class="border-t border-navy/15">{{ $footer }}</tfoot>
        @endif
    </table>
</div>
