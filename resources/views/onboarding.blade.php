<x-app-layout title="Set up your church">
    <section class="mx-auto max-w-4xl">
        <x-empty-state title="Your church workspace is waiting" description="We could not find a church linked to this account. Create a church workspace, or contact our team and we will help you get settled.">
            <x-slot:action>
                <div class="flex flex-wrap justify-center gap-3">
                    <x-button :href="route('register')">Create a church workspace</x-button>
                    <x-button :href="route('contact')" variant="secondary">Contact support</x-button>
                </div>
            </x-slot:action>
        </x-empty-state>

        <div class="mt-8 grid gap-5 sm:grid-cols-3">
            @foreach ([
                ['Register', 'Add your church details and choose a plan.'],
                ['Invite your team', 'Give pastors, finance leads and volunteers the right access.'],
                ['Begin serving', 'Record members, giving and sermons in one connected place.'],
            ] as $index => $step)
                <article class="rounded-[2px] border border-navy/10 bg-white/80 p-6">
                    <p class="font-display text-2xl text-gold">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</p>
                    <h2 class="mt-3 font-display text-lg text-navy">{{ $step[0] }}</h2>
                    <p class="mt-2 text-sm leading-6 text-ink/60">{{ $step[1] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-app-layout>
