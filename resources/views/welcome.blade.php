@php
    /**
     * The splash page a visitor lands on before they have uploaded anything.
     *
     * One screen that says what this is, then sections to scroll through that
     * say why it is worth their time, and an address to write to at the end.
     * Everything on it is content: the three lists below are the page, and
     * adding, reordering or rewording an entry redraws its section.
     */

    /**
     * Why this exists, in the order a rider runs into it.
     *
     * @var list<array{icon: string, title: string, body: string}>
     */
    $reasons = [
        [
            'icon' => 'truck',
            'title' => __('Route planners do not know about traffic'),
            'body' => __("The shortest, flattest line between two towns is very often the one with the most cars on it. Sometimes that road might be just fine, but other times it could be a traffic heavy nightmare."),
        ],
        [
            'icon' => 'users',
            'title' => __('Locals already know which roads to avoid'),
            'body' => __("The road everyone in town steers clear of is not marked 'AVOID ME' on any map. SteerClear allows locals to flag it so riders coming through know to avoid it."),
        ],
        [
            'icon' => 'exclamation-triangle',
            'title' => __('The data exists, just not on your map'),
            'body' => __('Traffic counts, speed limits and crash records are all public. None of them are in front of you while you are drawing a route, so the first time you learn a road is bad is usually from the shoulder of it.'),
        ]
    ];

    /**
     * What "AADT" means, for the rider who has not met the term before.
     *
     * Built here rather than written into the sentence below so the markup
     * is in one place, and styled after <flux:link> — a bare <a> has no
     * styling at all once Tailwind's reset has been over it. The underline
     * sits closer than that component's does, because this link wraps across
     * two lines of body text and Flux's offset puts the rule into the line
     * underneath it.
     */
    $aadtLink = '<a href="https://en.wikipedia.org/wiki/Annual_average_daily_traffic" target="_blank" rel="noopener noreferrer" class="font-medium underline underline-offset-3 decoration-current/40 hover:decoration-current">'.__('AADT').'</a>';

    /**
     * What a rider does with a new route, in the order they do it.
     *
     * A body may carry a link, in which case it is an HtmlString: Blade's
     * {{ }} escapes a plain string and hands an Htmlable straight through,
     * so the markup here renders while everything around it stays escaped.
     *
     * @var list<array{title: string, body: string|\Illuminate\Support\HtmlString}>
     */
    $steps = [
        [
            'title' => __('Plan it where you always do'),
            'body' => __('Build the route in RWGPS, Strava or anywhere else, then export it as a GPX file.'),
        ],
        [
            'title' => __('Upload the GPX file'),
            'body' => __('You know how to do this, no account needed.'),
        ],
        [
            'title' => __('Read the road before you ride it'),
            'body' => new Illuminate\Support\HtmlString(__('Every potentially busy road (those with :link recordings) along the route shows traffic, crash and speed limit data with a shareable breakdown.', ['link' => $aadtLink])),
        ],
    ];

    /**
     * What the breakdown puts under a route.
     *
     * @var list<array{icon: string, title: string, body: string}>
     */
    $shows = [
        [
            'icon' => 'signal',
            'title' => __('Traffic volume'),
            'body' => new Illuminate\Support\HtmlString(__('Average Annual Daily Traffic(:link) sourced from publically available state records.', ['link' => $aadtLink])),
        ],
        [
            'icon' => 'bolt',
            'title' => __('Speed limits'),
            'body' => __('Speed limit data taken from Open Street Maps(OSM). OSM is open source and relies on volunteers to fill in data, so some speed limits might be missing.'),
        ],
        [
            'icon' => 'exclamation-triangle',
            'title' => __('Crash reports'),
            'body' => __('Crash report data sourced from publically available state records.'),
        ],
        [
            'icon' => 'flag',
            'title' => __('Roads riders have flagged'),
            'body' => __('Local knowledge reviewed and verified by admins.'),
        ],
    ];

    /**
     * The address the contact section offers for feedback.
     */
    $contactEmail = 'iaverypadberg@gmail.com';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark motion-safe:scroll-smooth">
    <head>
        @include('partials.head', ['title' => __('Welcome')])
    </head>

    <body class="min-h-screen bg-white text-zinc-800 antialiased dark:bg-zinc-800 dark:text-zinc-200">
        {{-- Thin and translucent, so the artwork behind it is never cut in two
             by a solid band while the visitor is still on the first screen. --}}
        <header
            class="sticky top-0 z-50 border-b border-zinc-200/80 bg-white/80 backdrop-blur dark:border-zinc-700/80 dark:bg-zinc-800/80"
        >
            <div class="mx-auto flex max-w-6xl items-center gap-4 px-6 py-3">
                <x-app-logo href="{{ route('home') }}" />

                {{-- The in-page links are the first thing to go on a narrow
                     screen: the page scrolls, and the buttons are what a
                     visitor on a phone actually came for. --}}
                <nav class="ms-4 hidden items-center gap-6 text-sm md:flex" aria-label="{{ __('Sections of this page') }}">
                    <a href="#why" class="text-zinc-600 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">{{ __('Why it matters') }}</a>
                    <a href="#how" class="text-zinc-600 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">{{ __('How it works') }}</a>
                    <a href="#contact" class="text-zinc-600 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white">{{ __('Contact') }}</a>
                </nav>

                <flux:spacer />

                @auth
                    <flux:button :href="route('dashboard')" variant="primary" size="sm">
                        {{ __('Open the app') }}
                    </flux:button>
                @else
                    <flux:button :href="route('login')" variant="subtle" size="sm">
                        {{ __('Log in') }}
                    </flux:button>

                    {{-- The long label does not fit beside the mark and the
                         log-in button on a phone, so the phone gets the short
                         one rather than losing the button. --}}
                    <flux:button :href="route('register')" variant="primary" size="sm">
                        <span class="sm:hidden">{{ __('Sign up') }}</span>
                        <span class="max-sm:hidden">{{ __('Create an account') }}</span>
                    </flux:button>
                @endauth
            </div>
        </header>

        <main>
            {{-- The splash: mark, name, tagline, and room for the artwork. --}}
            <section class="relative isolate overflow-hidden">
                {{-- Backdrop.
                     ====================================================
                     ARTWORK SLOT 1 of 2 — the full-bleed background.

                     Replace the two gradient layers below with the image
                     when there is one, and keep it behind the text:

                     <img
                         src="{{ asset('images/hero-backdrop.jpg') }}"
                         alt=""
                         class="size-full object-cover opacity-30"
                     />

                     It carries no information, so it stays aria-hidden and
                     its alt text stays empty. --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                    <div class="absolute inset-0 bg-gradient-to-b from-zinc-100 via-white to-white dark:from-zinc-900 dark:via-zinc-800 dark:to-zinc-800"></div>
                    <div class="absolute inset-x-0 top-0 h-[40rem] bg-[radial-gradient(60%_60%_at_50%_0%,rgba(16,185,129,0.18),transparent_70%)]"></div>
                </div>

                <div class="mx-auto flex min-h-svh max-w-5xl flex-col items-center justify-center gap-8 px-6 pt-16 pb-20 text-center">
                    <div class="flex flex-col items-center gap-6">
                        <div class="flex size-20 items-center justify-center rounded-2xl bg-accent-content text-accent-foreground shadow-sm">
                            <x-app-logo-icon class="size-11 fill-current text-white dark:text-black" />
                        </div>

                        <h1 class="text-5xl font-semibold tracking-tight text-zinc-950 sm:text-6xl dark:text-white">
                            {{ config('app.name', 'Laravel') }}
                        </h1>

                        <p class="max-w-2xl text-2xl font-medium text-zinc-700 sm:text-3xl dark:text-zinc-300">
                            {{ __("Know what you're riding into.") }}
                        </p>

                        <p class="max-w-xl text-base text-zinc-600 dark:text-zinc-400">
                            {{ __('Upload a route and see the traffic, speed limits and crash history on every road along it — before you are out there in survival mode.') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <flux:button :href="route('routes.index')" variant="primary" icon="arrow-up-tray">
                            {{ __('Upload a route') }}
                        </flux:button>

                        {{-- Flagging a road needs an account, so a visitor
                             without one is sent to the sign-up rather than
                             into a login wall. --}}
                        <flux:button :href="auth()->check() ? route('flags.index') : route('register')" variant="filled" icon="flag">
                            {{ __('Flag a road') }}
                        </flux:button>
                    </div>

                    <p class="text-sm text-zinc-500 dark:text-zinc-400">
                        {{ __('No account needed to upload a route.') }}
                    </p>

                    {{-- ====================================================
                         ARTWORK SLOT 2 of 2 — the hero image.

                         Replace this whole placeholder block with the art or
                         a screenshot, keeping the frame around it:

                         <img
                             src="{{ asset('images/hero.png') }}"
                             alt="{{ __('A route with its busiest roads marked in red') }}"
                             class="w-full rounded-2xl border border-zinc-200 shadow-xl dark:border-zinc-700"
                         />
                         ==================================================== --}}
                    <div
                        class="relative mt-4 grid aspect-video w-full max-w-4xl place-items-center overflow-hidden rounded-2xl border-2 border-dashed border-zinc-300 bg-white/60 dark:border-zinc-600 dark:bg-zinc-900/40"
                        data-test="hero-artwork"
                    >
                        <x-placeholder-pattern class="absolute inset-0 size-full stroke-zinc-900/10 dark:stroke-white/10" />

                        <div class="relative flex flex-col items-center gap-2 p-6 text-zinc-500 dark:text-zinc-400">
                            <flux:icon.photo class="size-8" />
                            <span class="text-sm font-medium">{{ __('Artwork goes here') }}</span>
                        </div>
                    </div>

                    {{-- Says plainly that there is more below, for a visitor
                         who landed on a screen the splash fills exactly. --}}
                    <a
                        href="#why"
                        class="mt-2 inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white"
                    >
                        {{ __('Why this exists') }}
                        <flux:icon.chevron-down class="size-4" />
                    </a>
                </div>
            </section>

            {{-- scroll-mt keeps the sticky header from landing on top of a
                 heading when one of the nav links jumps here. --}}
            <section id="why" class="scroll-mt-20 border-t border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900" data-test="why">
                <div class="mx-auto flex max-w-6xl flex-col gap-10 px-6 py-20">
                    <div class="flex max-w-2xl flex-col gap-3">
                        <flux:heading size="xl" level="2">{{ __('Why it matters') }}</flux:heading>

                        <flux:text class="text-base">
                            {{ __("Planning a ride somewhere new is usually a series of best guesses. Sometimes, you guess wrong and end up on a road with 60mph semi trucks. Wouldn't it be great to know that ahead of time?") }}
                        </flux:text>
                    </div>

                    <div class="grid gap-6 md:grid-cols-3">
                        @foreach ($reasons as $reason)
                            <div class="flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
                                <span class="flex size-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200" aria-hidden="true">
                                    <flux:icon :name="$reason['icon']" class="size-5" />
                                </span>

                                <flux:heading level="3">{{ $reason['title'] }}</flux:heading>
                                <flux:text>{{ $reason['body'] }}</flux:text>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="how" class="scroll-mt-20 border-t border-zinc-200 dark:border-zinc-700" data-test="how-it-works">
                <div class="mx-auto flex max-w-6xl flex-col gap-10 px-6 py-20">
                    <div class="flex max-w-2xl flex-col gap-3">
                        <flux:heading size="xl" level="2">{{ __('How it works') }}</flux:heading>

                    </div>

                    {{-- role="list" because Tailwind's reset strips the list
                         styling, and a list without it is not announced as one. --}}
                    <ol role="list" class="grid gap-6 md:grid-cols-3">
                        @foreach ($steps as $index => $step)
                            <li class="flex flex-col gap-3 rounded-xl border border-zinc-200 p-6 dark:border-zinc-700" data-test="step">
                                <span
                                    class="flex size-9 items-center justify-center rounded-lg bg-accent-content text-sm font-semibold tabular-nums text-accent-foreground"
                                    aria-hidden="true"
                                >{{ $index + 1 }}</span>

                                <flux:heading level="3">{{ $step['title'] }}</flux:heading>
                                <flux:text>{{ $step['body'] }}</flux:text>
                                {{-- <flux:text>{{ $step['body2'] }}</flux:text> --}}
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <section class="border-t border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900" data-test="what-you-see">
                <div class="mx-auto flex max-w-6xl flex-col gap-10 px-6 py-20">
                    <div class="flex max-w-2xl flex-col gap-3">
                        <flux:heading size="xl" level="2">{{ __('What you get back') }}</flux:heading>

                        {{-- <flux:text class="text-base">
                            {{ __('Everything known about the roads on your route') }}
                        </flux:text> --}}
                    </div>

                    <div class="grid gap-x-10 gap-y-8 sm:grid-cols-2">
                        @foreach ($shows as $item)
                            <div class="flex gap-4">
                                <span class="mt-0.5 flex size-10 shrink-0 items-center justify-center rounded-lg bg-white text-zinc-700 ring-1 ring-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700" aria-hidden="true">
                                    <flux:icon :name="$item['icon']" class="size-5" />
                                </span>

                                <div class="flex flex-col gap-1">
                                    <flux:heading level="3">{{ $item['title'] }}</flux:heading>
                                    <flux:text>{{ $item['body'] }}</flux:text>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="border-t border-zinc-200 dark:border-zinc-700" data-test="cta">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 py-20 text-center">
                    <flux:heading size="xl" level="2">{{ __('Experiment with your own route') }}</flux:heading>

                    <flux:text class="text-base">
                        {{ __('Maybe your local loop?') }}
                    </flux:text>

                    <flux:button :href="route('routes.index')" variant="primary" icon="arrow-up-tray">
                        {{ __('Upload a route') }}
                    </flux:button>
                </div>
            </section>

            <section id="contact" class="scroll-mt-20 border-t border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900" data-test="contact">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 py-20 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <flux:heading size="xl" level="2">{{ __('Get in touch') }}</flux:heading>

                        <flux:text class="max-w-xl text-base">
                            {{ __('This is a small project that can improve with community input. Ideas, bad roads, bug reports — all welcome.') }}
                        </flux:text>
                    </div>

                    {{-- The address is copyable rather than a mailto: link, so
                         clicking it never hands the visitor off to a webmail
                         compose window. Both the address and the icon beside
                         it run the same copy. --}}
                    <div
                        class="flex items-center gap-1.5"
                        x-data="{
                            copy() {
                                navigator.clipboard.writeText(@js($contactEmail));

                                $dispatch('toast-show', {
                                    duration: 3000,
                                    slots: { text: @js(__('Email address copied.')) },
                                    dataset: { variant: 'success' },
                                });
                            },
                        }"
                    >
                        <flux:icon.envelope variant="micro" class="text-zinc-400 dark:text-zinc-500" />

                        <button
                            type="button"
                            x-on:click="copy()"
                            class="cursor-pointer text-base font-semibold text-zinc-600 hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white"
                            data-test="copy-email-address"
                        >
                            {{ $contactEmail }}
                        </button>

                        <flux:button
                            variant="ghost"
                            size="xs"
                            icon="clipboard"
                            icon:variant="micro"
                            square
                            inset="top bottom"
                            :tooltip="__('Copy email address')"
                            :aria-label="__('Copy email address')"
                            data-test="copy-email"
                            x-on:click="copy()"
                        />
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-zinc-200 dark:border-zinc-700">
            <div class="mx-auto flex max-w-6xl flex-col items-center gap-4 px-6 py-8 sm:flex-row sm:justify-between">
                <x-app-logo href="{{ route('home') }}" />

                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ __('Built for riders who would rather know beforehand.') }}
                </p>
            </div>
        </footer>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
