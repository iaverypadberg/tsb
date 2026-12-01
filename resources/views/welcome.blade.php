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
            'body' => __('Traffic counts, speed limits and crash records are all public, but none of them are easily accesible on your mapping software of choice. SteerClear lets you leverage this data for a safer ride.'),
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
            'title' => __('Plan the route with your favorite software'),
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

    /**
     * The roadmap, earliest at the top.
     *
     * This list is the whole timeline: add, reorder or reword an entry and the
     * markup below redraws itself. Each one takes a status, a title and a line
     * about it, where `status` is one of:
     *
     *   'done'    — built, and in the app now
     *   'current' — being worked on
     *   'next'    — planned, not started
     *
     * `when` is free text — 'Shipped', 'Spring', 'Someday' — and may be left
     * out entirely, in which case no badge is drawn.
     *
     * @var list<array{status: string, when: string|null, title: string, body: string}>
     */
    
    $roadmap = [
        [
            'status' => 'done',
            // 'when' => __('Shipped'),
            'title' => __('Viewing of traffic data along a route'),
            'body' => __('See an in depth breakdown of traffic, crashes & speed limits along your proposed route. Share the breakdown with friends to get your point across.'),
        ],
        [
            'status' => 'done',
            // 'when' => __('Shipped'),
            'title' => __('Flagging of dangerous roads'),
            'body' => __('There is no replacement for local knowledge when it comes to dangerous roads. If you ride around the area and know about a dangerous road, please flag it so that new cyclists or folks coming from out of town know to avoid it.'),
        ],
        [
            'status' => 'current',
            'when' => __('In progress'),
            'title' => __('Danger scoring'),
            'body' => __("While traffic, crash and speed limit data are all useful data points when figuring out which roads to ride on, it can be a lot of information to look at. When this feature is implemented it will use all of these information sources and a customizable rider risk profile to flag roads for you."),
        ],
        [
            'status' => 'next',
            'when' => null,
            'title' => __('Add states'),
            'body' => __('Vermont is currently the only state with uploaded traffic data. Expanding this to other states in the US is a primary goal.'),
        ],
    ];

    /**
     * How each status is drawn: the dot on the line, and the badge beside the
     * title. Colour is never the only signal — the badge says it in words and
     * a planned step is hollow where a finished one is filled.
     *
     * @var array<string, array{dot: string, badge: string}>
     */
    $statusStyles = [
        'done' => [
            'dot' => 'bg-emerald-500 text-white',
            'badge' => 'emerald',
        ],
        'current' => [
            'dot' => 'bg-blue-500 text-white ring-4 ring-blue-500/20',
            'badge' => 'blue',
        ],
        'next' => [
            'dot' => 'border-2 border-neutral-300 bg-white dark:border-neutral-600 dark:bg-zinc-800',
            'badge' => 'zinc',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark motion-safe:scroll-smooth">
    <head>
        @include('partials.head', ['title' => __('Welcome')])

        {{-- The hero map draws itself in the order the story is told: the busy
             highway first, then the quiet back road beside it, then the turn
             between them. Every piece shares one --hero-cycle and states its
             own timing as a percentage of it, so the three stay in step and the
             whole picture clears and restarts together rather than drifting
             apart. One number sets the tempo.

             Within a 10s cycle:
                 0.0s - 0.8s   the highway draws
                 0.8s - 1.5s   its numbers land
                 1.8s - 2.5s   the back road draws
                 2.5s - 3.2s   its numbers land
                 3.5s - 3.9s   the turn arrow draws
                 3.9s - 4.5s   its head lands
                 4.5s - 9.2s   the finished map holds
                 9.2s - 10.0s  everything clears, and it begins again

             The whole block is inside prefers-reduced-motion: no-preference, so
             a visitor who asked for less motion gets the finished map, complete
             and still, instead of a loop that never stops. --}}
        <style>
            @media (prefers-reduced-motion: no-preference) {
                [data-test="hero-routes"] {
                    --hero-cycle: 10s;
                }

                .hero-route__line,
                .hero-route__label,
                .hero-route__head {
                    animation-duration: var(--hero-cycle);
                    animation-iteration-count: infinite;
                    animation-timing-function: ease-out;
                    animation-fill-mode: both;
                }

                /* Each road carries pathLength="1", so a single unit of dash
                   covers it whatever its real length: offset 1 is an undrawn
                   road, offset 0 a finished one. */
                .hero-route__line {
                    stroke-dasharray: 1;
                }

                /* 1. Busy. */
                #route-highway .hero-route__line  { animation-name: hero-draw-busy; }
                #route-highway .hero-route__label { animation-name: hero-land-busy; }

                @keyframes hero-draw-busy {
                    0%       { stroke-dashoffset: 1; opacity: 1; }
                    10%, 92%  { stroke-dashoffset: 0; opacity: 1; }
                    100%     { stroke-dashoffset: 0; opacity: 0; }
                }

                @keyframes hero-land-busy {
                    0%, 10%   { opacity: 0; }
                    15%, 92% { opacity: 1; }
                    100%     { opacity: 0; }
                }

                /* 2. Not busy. */
                #route-back-road .hero-route__line  { animation-name: hero-draw-quiet; }
                #route-back-road .hero-route__label { animation-name: hero-land-quiet; }

                @keyframes hero-draw-quiet {
                    0%, 16%  { stroke-dashoffset: 1; opacity: 1; }
                    25%, 92% { stroke-dashoffset: 0; opacity: 1; }
                    100%     { stroke-dashoffset: 0; opacity: 0; }
                }

                @keyframes hero-land-quiet {
                    0%, 25%  { opacity: 0; }
                    32%, 92% { opacity: 1; }
                    100%     { opacity: 0; }
                }

                /* 3. The turn. Its stroke is round-capped, which would show as
                   a dot while the dash is still zero-length, so it stays
                   transparent until the moment it starts drawing. */
                #route-arrow .hero-route__line { animation-name: hero-draw-turn; }
                #route-arrow .hero-route__head { animation-name: hero-land-turn; }

                @keyframes hero-draw-turn {
                    0%, 35%  { stroke-dashoffset: 1; opacity: 0; }
                    35.1%    { stroke-dashoffset: 1; opacity: 1; }
                    39%, 92% { stroke-dashoffset: 0; opacity: 1; }
                    100%     { stroke-dashoffset: 0; opacity: 0; }
                }

                @keyframes hero-land-turn {
                    0%, 39%  { opacity: 0; }
                    45%, 92% { opacity: 1; }
                    100%     { opacity: 0; }
                }
            }
        </style>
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
                    <flux:button :href="route('routes.index')" variant="primary" size="sm">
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
                            {{ __("Upload your route to see traffic, speed limits and crash history.") }}
                        </p>

                        <div>
                            <p class="max-w-xl text-base font-bold text-zinc-600 dark:text-zinc-400">
                                {{ __("States where mapping is supported:") }}
                            </p>
                            <ul class="list-inside list-disc space-y-1 text-neutral-500 dark:text-neutral-400">
                                <li>{{ __("Vermont") }}</li>
                            
                            </ul>
                        </div>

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
{{-- 
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">
                        {{ __('No account needed to upload a route.') }}
                    </p> --}}

                    {{-- ====================================================
                         ARTWORK SLOT 2 of 2 — the hero image.

                         One map with two routes drawn on it. The pieces are
                         separate files so a route can be restyled or animated
                         on its own, and they are stacked in the same
                         1119 x 631 space the map was drawn in: every offset
                         below is that coordinate divided by the map's width
                         or height, so the whole stack scales as one picture.
                         ==================================================== --}}
                    <figure
                        class="relative mt-4 w-full max-w-4xl overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xl dark:border-zinc-700"
                        data-test="hero-artwork"
                    >
                        {{-- Everything lives in one <svg> and one coordinate
                             system: the map is placed in the same 1119 x 631
                             space the routes were drawn in, so the frame can be
                             any size or shape and the routes stay welded to the
                             roads. The viewBox also gives the <svg> its own
                             aspect ratio, so the figure needs no height of its
                             own.

                             The map is referenced rather than inlined: it is a
                             140 KB screenshot, and inlining it would re-send
                             those bytes on every page load instead of letting
                             the browser cache the file. It never animates. --}}
                        <svg
                            viewBox="0 0 1119 631"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            class="block h-auto w-full"
                            role="img"
                            aria-labelledby="hero-map-title"
                            data-test="hero-routes"
                        >
                            <title id="hero-map-title">{{ __('A map of two routes between the same two points: a highway carrying 20,000 cars a day with 50 crashes a year at 50mph, and a back road carrying 3,000 cars a day with 4 crashes a year at 35mph.') }}</title>

                            {{-- The stage. --}}
                            <image
                                href="{{ asset('images/hero/map.png') }}"
                                x="0"
                                y="0"
                                width="1119"
                                height="631"
                            />
                            {{-- Not busy --}}
                            {{-- The back road: 3,000 cars/day, 4 crashes/year, 35mph. --}}
                            <svg id="route-back-road" overflow="visible" x="360" y="-2" width="188" height="546" viewBox="0 0 182 542" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M182 542.952C146.92 476.051 74.5243 337.657 71 322.952C67.4757 308.247 35.3163 102.463 19 0.952148" stroke-width="12" stroke="#5CA1F0" pathLength="1" class="hero-route__line"/>
                                <g class="hero-route__label">
                                <rect y="296.952" width="143" height="67" rx="8" fill="#5CA1F0"/>
                                <path d="M19.576 319.072C18.968 319.072 18.42 318.964 17.932 318.748C17.452 318.524 17.06 318.2 16.756 317.776C16.46 317.344 16.288 316.82 16.24 316.204H18.076C18.14 316.7 18.292 317.068 18.532 317.308C18.772 317.54 19.096 317.656 19.504 317.656C19.856 317.656 20.148 317.552 20.38 317.344C20.62 317.136 20.74 316.832 20.74 316.432C20.74 316.048 20.624 315.74 20.392 315.508C20.168 315.268 19.784 315.148 19.24 315.148H18.472V313.756H19.204C19.676 313.756 20.016 313.652 20.224 313.444C20.432 313.236 20.536 312.972 20.536 312.652C20.536 312.348 20.456 312.1 20.296 311.908C20.136 311.708 19.864 311.608 19.48 311.608C19.152 311.608 18.868 311.708 18.628 311.908C18.388 312.108 18.24 312.412 18.184 312.82H16.336C16.408 312.276 16.58 311.808 16.852 311.416C17.124 311.024 17.488 310.724 17.944 310.516C18.4 310.3 18.932 310.192 19.54 310.192C20.148 310.192 20.668 310.288 21.1 310.48C21.54 310.664 21.88 310.928 22.12 311.272C22.36 311.616 22.48 312.028 22.48 312.508C22.48 312.908 22.388 313.26 22.204 313.564C22.02 313.868 21.788 314.104 21.508 314.272C21.236 314.44 20.96 314.524 20.68 314.524L20.668 314.272C21.092 314.272 21.456 314.376 21.76 314.584C22.064 314.784 22.296 315.056 22.456 315.4C22.616 315.736 22.696 316.112 22.696 316.528C22.696 317.048 22.56 317.5 22.288 317.884C22.016 318.268 21.644 318.564 21.172 318.772C20.7 318.972 20.168 319.072 19.576 319.072ZM23.3651 320.968V320.092C23.7411 319.98 23.9851 319.816 24.0971 319.6C24.2091 319.384 24.2651 319.104 24.2651 318.76L24.9971 318.952H23.3411V316.972H25.3211V318.376C25.3211 319.008 25.1731 319.552 24.8771 320.008C24.5811 320.464 24.0771 320.784 23.3651 320.968ZM29.549 319.072C28.829 319.072 28.185 318.884 27.617 318.508C27.057 318.124 26.617 317.596 26.297 316.924C25.977 316.244 25.817 315.468 25.817 314.596C25.817 313.724 25.977 312.96 26.297 312.304C26.617 311.64 27.057 311.124 27.617 310.756C28.185 310.38 28.829 310.192 29.549 310.192C30.277 310.192 30.921 310.38 31.481 310.756C32.041 311.124 32.481 311.64 32.801 312.304C33.121 312.96 33.281 313.724 33.281 314.596C33.281 315.476 33.121 316.252 32.801 316.924C32.481 317.596 32.037 318.124 31.469 318.508C30.909 318.884 30.269 319.072 29.549 319.072ZM29.549 317.536C29.957 317.536 30.293 317.4 30.557 317.128C30.821 316.856 31.017 316.496 31.145 316.048C31.273 315.6 31.337 315.112 31.337 314.584C31.337 314.056 31.273 313.576 31.145 313.144C31.017 312.712 30.821 312.368 30.557 312.112C30.293 311.856 29.957 311.728 29.549 311.728C29.141 311.728 28.805 311.86 28.541 312.124C28.277 312.38 28.081 312.724 27.953 313.156C27.825 313.588 27.761 314.064 27.761 314.584C27.761 315.12 27.825 315.612 27.953 316.06C28.081 316.508 28.277 316.868 28.541 317.14C28.813 317.404 29.149 317.536 29.549 317.536ZM37.8576 319.072C37.1376 319.072 36.4936 318.884 35.9256 318.508C35.3656 318.124 34.9256 317.596 34.6056 316.924C34.2856 316.244 34.1256 315.468 34.1256 314.596C34.1256 313.724 34.2856 312.96 34.6056 312.304C34.9256 311.64 35.3656 311.124 35.9256 310.756C36.4936 310.38 37.1376 310.192 37.8576 310.192C38.5856 310.192 39.2296 310.38 39.7896 310.756C40.3496 311.124 40.7896 311.64 41.1096 312.304C41.4296 312.96 41.5896 313.724 41.5896 314.596C41.5896 315.476 41.4296 316.252 41.1096 316.924C40.7896 317.596 40.3456 318.124 39.7776 318.508C39.2176 318.884 38.5776 319.072 37.8576 319.072ZM37.8576 317.536C38.2656 317.536 38.6016 317.4 38.8656 317.128C39.1296 316.856 39.3256 316.496 39.4536 316.048C39.5816 315.6 39.6456 315.112 39.6456 314.584C39.6456 314.056 39.5816 313.576 39.4536 313.144C39.3256 312.712 39.1296 312.368 38.8656 312.112C38.6016 311.856 38.2656 311.728 37.8576 311.728C37.4496 311.728 37.1136 311.86 36.8496 312.124C36.5856 312.38 36.3896 312.724 36.2616 313.156C36.1336 313.588 36.0696 314.064 36.0696 314.584C36.0696 315.12 36.1336 315.612 36.2616 316.06C36.3896 316.508 36.5856 316.868 36.8496 317.14C37.1216 317.404 37.4576 317.536 37.8576 317.536ZM46.1662 319.072C45.4462 319.072 44.8022 318.884 44.2342 318.508C43.6742 318.124 43.2342 317.596 42.9142 316.924C42.5942 316.244 42.4342 315.468 42.4342 314.596C42.4342 313.724 42.5942 312.96 42.9142 312.304C43.2342 311.64 43.6742 311.124 44.2342 310.756C44.8022 310.38 45.4462 310.192 46.1662 310.192C46.8942 310.192 47.5382 310.38 48.0982 310.756C48.6582 311.124 49.0982 311.64 49.4182 312.304C49.7382 312.96 49.8982 313.724 49.8982 314.596C49.8982 315.476 49.7382 316.252 49.4182 316.924C49.0982 317.596 48.6542 318.124 48.0862 318.508C47.5262 318.884 46.8862 319.072 46.1662 319.072ZM46.1662 317.536C46.5742 317.536 46.9102 317.4 47.1742 317.128C47.4382 316.856 47.6342 316.496 47.7622 316.048C47.8902 315.6 47.9542 315.112 47.9542 314.584C47.9542 314.056 47.8902 313.576 47.7622 313.144C47.6342 312.712 47.4382 312.368 47.1742 312.112C46.9102 311.856 46.5742 311.728 46.1662 311.728C45.7582 311.728 45.4222 311.86 45.1582 312.124C44.8942 312.38 44.6982 312.724 44.5702 313.156C44.4422 313.588 44.3782 314.064 44.3782 314.584C44.3782 315.12 44.4422 315.612 44.5702 316.06C44.6982 316.508 44.8942 316.868 45.1582 317.14C45.4302 317.404 45.7662 317.536 46.1662 317.536ZM56.0311 319.072C55.3911 319.072 54.8271 318.936 54.3391 318.664C53.8511 318.392 53.4671 318.016 53.1871 317.536C52.9151 317.056 52.7791 316.508 52.7791 315.892C52.7791 315.276 52.9151 314.728 53.1871 314.248C53.4671 313.768 53.8511 313.392 54.3391 313.12C54.8271 312.848 55.3911 312.712 56.0311 312.712C56.5671 312.712 57.0471 312.812 57.4711 313.012C57.9031 313.204 58.2551 313.472 58.5271 313.816C58.8071 314.16 58.9871 314.564 59.0671 315.028H57.3271C57.2391 314.732 57.0791 314.508 56.8471 314.356C56.6231 314.204 56.3591 314.128 56.0551 314.128C55.7671 314.128 55.5151 314.2 55.2991 314.344C55.0911 314.488 54.9311 314.692 54.8191 314.956C54.7071 315.22 54.6511 315.532 54.6511 315.892C54.6511 316.252 54.7071 316.564 54.8191 316.828C54.9311 317.092 55.0911 317.296 55.2991 317.44C55.5151 317.584 55.7671 317.656 56.0551 317.656C56.3591 317.656 56.6231 317.58 56.8471 317.428C57.0791 317.276 57.2391 317.052 57.3271 316.756H59.0671C58.9871 317.22 58.8071 317.624 58.5271 317.968C58.2551 318.312 57.9031 318.584 57.4711 318.784C57.0471 318.976 56.5671 319.072 56.0311 319.072ZM63.7322 318.952C63.6842 318.776 63.6482 318.588 63.6242 318.388C63.6082 318.188 63.6002 317.956 63.6002 317.692H63.5522V314.8C63.5522 314.552 63.4682 314.36 63.3002 314.224C63.1402 314.08 62.9002 314.008 62.5802 314.008C62.2762 314.008 62.0322 314.06 61.8482 314.164C61.6722 314.268 61.5562 314.42 61.5002 314.62H59.7842C59.8642 314.068 60.1482 313.612 60.6362 313.252C61.1242 312.892 61.7922 312.712 62.6402 312.712C63.5202 312.712 64.1922 312.908 64.6562 313.3C65.1202 313.692 65.3522 314.256 65.3522 314.992V317.692C65.3522 317.892 65.3642 318.096 65.3882 318.304C65.4202 318.504 65.4682 318.72 65.5322 318.952H63.7322ZM61.5962 319.072C60.9882 319.072 60.5042 318.92 60.1442 318.616C59.7842 318.304 59.6042 317.892 59.6042 317.38C59.6042 316.812 59.8162 316.356 60.2402 316.012C60.6722 315.66 61.2722 315.432 62.0402 315.328L63.8282 315.076V316.12L62.3402 316.348C62.0202 316.396 61.7842 316.484 61.6322 316.612C61.4802 316.74 61.4042 316.916 61.4042 317.14C61.4042 317.34 61.4762 317.492 61.6202 317.596C61.7642 317.7 61.9562 317.752 62.1962 317.752C62.5722 317.752 62.8922 317.652 63.1562 317.452C63.4202 317.244 63.5522 317.004 63.5522 316.732L63.7202 317.692C63.5442 318.148 63.2762 318.492 62.9162 318.724C62.5562 318.956 62.1162 319.072 61.5962 319.072ZM66.7356 318.952V312.832H68.4996V314.272H68.5356V318.952H66.7356ZM68.5356 315.76L68.3796 314.308C68.5236 313.788 68.7596 313.392 69.0876 313.12C69.4156 312.848 69.8236 312.712 70.3116 312.712C70.4636 312.712 70.5756 312.728 70.6476 312.76V314.44C70.6076 314.424 70.5516 314.416 70.4796 314.416C70.4076 314.408 70.3196 314.404 70.2156 314.404C69.6396 314.404 69.2156 314.508 68.9436 314.716C68.6716 314.916 68.5356 315.264 68.5356 315.76ZM73.9186 319.072C73.0226 319.072 72.3106 318.892 71.7826 318.532C71.2546 318.172 70.9666 317.676 70.9186 317.044H72.5266C72.5666 317.316 72.7026 317.524 72.9346 317.668C73.1746 317.804 73.5026 317.872 73.9186 317.872C74.2946 317.872 74.5666 317.82 74.7346 317.716C74.9106 317.604 74.9986 317.448 74.9986 317.248C74.9986 317.096 74.9466 316.98 74.8426 316.9C74.7466 316.812 74.5666 316.74 74.3026 316.684L73.3186 316.48C72.5906 316.328 72.0546 316.1 71.7106 315.796C71.3666 315.484 71.1946 315.084 71.1946 314.596C71.1946 314.004 71.4226 313.544 71.8786 313.216C72.3346 312.88 72.9706 312.712 73.7866 312.712C74.5946 312.712 75.2386 312.876 75.7186 313.204C76.1986 313.524 76.4626 313.972 76.5106 314.548H74.9026C74.8706 314.34 74.7586 314.184 74.5666 314.08C74.3746 313.968 74.1026 313.912 73.7506 313.912C73.4306 313.912 73.1906 313.96 73.0306 314.056C72.8786 314.144 72.8026 314.272 72.8026 314.44C72.8026 314.584 72.8666 314.7 72.9946 314.788C73.1226 314.868 73.3346 314.94 73.6306 315.004L74.7346 315.232C75.3506 315.36 75.8146 315.6 76.1266 315.952C76.4466 316.296 76.6066 316.704 76.6066 317.176C76.6066 317.776 76.3706 318.244 75.8986 318.58C75.4346 318.908 74.7746 319.072 73.9186 319.072ZM76.7219 319.912L79.9019 309.712H81.4619L78.2819 319.912H76.7219ZM85.9387 318.952V317.596L86.0587 317.62C85.9787 318.06 85.7387 318.412 85.3387 318.676C84.9467 318.94 84.4747 319.072 83.9227 319.072C83.3627 319.072 82.8747 318.944 82.4587 318.688C82.0507 318.424 81.7347 318.056 81.5107 317.584C81.2867 317.112 81.1747 316.556 81.1747 315.916C81.1747 315.268 81.2907 314.704 81.5227 314.224C81.7547 313.744 82.0787 313.372 82.4947 313.108C82.9187 312.844 83.4107 312.712 83.9707 312.712C84.5547 312.712 85.0267 312.848 85.3867 313.12C85.7547 313.392 85.9707 313.764 86.0347 314.236L85.9027 314.248V310.312H87.7027V318.952H85.9387ZM84.4987 317.632C84.9227 317.632 85.2667 317.484 85.5307 317.188C85.7947 316.884 85.9267 316.452 85.9267 315.892C85.9267 315.332 85.7907 314.904 85.5187 314.608C85.2547 314.304 84.9067 314.152 84.4747 314.152C84.0587 314.152 83.7147 314.304 83.4427 314.608C83.1787 314.912 83.0467 315.344 83.0467 315.904C83.0467 316.464 83.1787 316.892 83.4427 317.188C83.7147 317.484 84.0667 317.632 84.4987 317.632ZM92.9939 318.952C92.9459 318.776 92.9099 318.588 92.8859 318.388C92.8699 318.188 92.8619 317.956 92.8619 317.692H92.8139V314.8C92.8139 314.552 92.7299 314.36 92.5619 314.224C92.4019 314.08 92.1619 314.008 91.8419 314.008C91.5379 314.008 91.2939 314.06 91.1099 314.164C90.9339 314.268 90.8179 314.42 90.7619 314.62H89.0459C89.1259 314.068 89.4099 313.612 89.8979 313.252C90.3859 312.892 91.0539 312.712 91.9019 312.712C92.7819 312.712 93.4539 312.908 93.9179 313.3C94.3819 313.692 94.6139 314.256 94.6139 314.992V317.692C94.6139 317.892 94.6259 318.096 94.6499 318.304C94.6819 318.504 94.7299 318.72 94.7939 318.952H92.9939ZM90.8579 319.072C90.2499 319.072 89.7659 318.92 89.4059 318.616C89.0459 318.304 88.8659 317.892 88.8659 317.38C88.8659 316.812 89.0779 316.356 89.5019 316.012C89.9339 315.66 90.5339 315.432 91.3019 315.328L93.0899 315.076V316.12L91.6019 316.348C91.2819 316.396 91.0459 316.484 90.8939 316.612C90.7419 316.74 90.6659 316.916 90.6659 317.14C90.6659 317.34 90.7379 317.492 90.8819 317.596C91.0259 317.7 91.2179 317.752 91.4579 317.752C91.8339 317.752 92.1539 317.652 92.4179 317.452C92.6819 317.244 92.8139 317.004 92.8139 316.732L92.9819 317.692C92.8059 318.148 92.5379 318.492 92.1779 318.724C91.8179 318.956 91.3779 319.072 90.8579 319.072ZM95.9109 321.412L97.6029 317.668L97.9149 317.152L99.4989 312.832H101.419L97.7109 321.412H95.9109ZM97.2069 318.832L94.8549 312.832H96.7989L98.7309 318.304L97.2069 318.832ZM20.488 333.952V331.672L20.584 331.432V326.5L21.316 326.896L17.812 331.54L16.96 330.904H23.224V332.32H16.288V330.904L20.536 325.312H22.36V333.952H20.488ZM29.242 334.072C28.602 334.072 28.038 333.936 27.55 333.664C27.062 333.392 26.678 333.016 26.398 332.536C26.126 332.056 25.99 331.508 25.99 330.892C25.99 330.276 26.126 329.728 26.398 329.248C26.678 328.768 27.062 328.392 27.55 328.12C28.038 327.848 28.602 327.712 29.242 327.712C29.778 327.712 30.258 327.812 30.682 328.012C31.114 328.204 31.466 328.472 31.738 328.816C32.018 329.16 32.198 329.564 32.278 330.028H30.538C30.45 329.732 30.29 329.508 30.058 329.356C29.834 329.204 29.57 329.128 29.266 329.128C28.978 329.128 28.726 329.2 28.51 329.344C28.302 329.488 28.142 329.692 28.03 329.956C27.918 330.22 27.862 330.532 27.862 330.892C27.862 331.252 27.918 331.564 28.03 331.828C28.142 332.092 28.302 332.296 28.51 332.44C28.726 332.584 28.978 332.656 29.266 332.656C29.57 332.656 29.834 332.58 30.058 332.428C30.29 332.276 30.45 332.052 30.538 331.756H32.278C32.198 332.22 32.018 332.624 31.738 332.968C31.466 333.312 31.114 333.584 30.682 333.784C30.258 333.976 29.778 334.072 29.242 334.072ZM33.2083 333.952V327.832H34.9723V329.272H35.0083V333.952H33.2083ZM35.0083 330.76L34.8523 329.308C34.9963 328.788 35.2323 328.392 35.5603 328.12C35.8883 327.848 36.2963 327.712 36.7843 327.712C36.9363 327.712 37.0483 327.728 37.1203 327.76V329.44C37.0803 329.424 37.0243 329.416 36.9523 329.416C36.8803 329.408 36.7923 329.404 36.6883 329.404C36.1123 329.404 35.6883 329.508 35.4163 329.716C35.1443 329.916 35.0083 330.264 35.0083 330.76ZM41.6189 333.952C41.5709 333.776 41.5349 333.588 41.5109 333.388C41.4949 333.188 41.4869 332.956 41.4869 332.692H41.4389V329.8C41.4389 329.552 41.3549 329.36 41.1869 329.224C41.0269 329.08 40.7869 329.008 40.4669 329.008C40.1629 329.008 39.9189 329.06 39.7349 329.164C39.5589 329.268 39.4429 329.42 39.3869 329.62H37.6709C37.7509 329.068 38.0349 328.612 38.5229 328.252C39.0109 327.892 39.6789 327.712 40.5269 327.712C41.4069 327.712 42.0789 327.908 42.5429 328.3C43.0069 328.692 43.2389 329.256 43.2389 329.992V332.692C43.2389 332.892 43.2509 333.096 43.2749 333.304C43.3069 333.504 43.3549 333.72 43.4189 333.952H41.6189ZM39.4829 334.072C38.8749 334.072 38.3909 333.92 38.0309 333.616C37.6709 333.304 37.4909 332.892 37.4909 332.38C37.4909 331.812 37.7029 331.356 38.1269 331.012C38.5589 330.66 39.1589 330.432 39.9269 330.328L41.7149 330.076V331.12L40.2269 331.348C39.9069 331.396 39.6709 331.484 39.5189 331.612C39.3669 331.74 39.2909 331.916 39.2909 332.14C39.2909 332.34 39.3629 332.492 39.5069 332.596C39.6509 332.7 39.8429 332.752 40.0829 332.752C40.4589 332.752 40.7789 332.652 41.0429 332.452C41.3069 332.244 41.4389 332.004 41.4389 331.732L41.6069 332.692C41.4309 333.148 41.1629 333.492 40.8029 333.724C40.4429 333.956 40.0029 334.072 39.4829 334.072ZM46.9303 334.072C46.0343 334.072 45.3223 333.892 44.7943 333.532C44.2663 333.172 43.9783 332.676 43.9303 332.044H45.5383C45.5783 332.316 45.7143 332.524 45.9463 332.668C46.1863 332.804 46.5143 332.872 46.9303 332.872C47.3063 332.872 47.5783 332.82 47.7463 332.716C47.9223 332.604 48.0103 332.448 48.0103 332.248C48.0103 332.096 47.9583 331.98 47.8543 331.9C47.7583 331.812 47.5783 331.74 47.3143 331.684L46.3303 331.48C45.6023 331.328 45.0663 331.1 44.7223 330.796C44.3783 330.484 44.2063 330.084 44.2063 329.596C44.2063 329.004 44.4343 328.544 44.8903 328.216C45.3463 327.88 45.9823 327.712 46.7983 327.712C47.6063 327.712 48.2503 327.876 48.7303 328.204C49.2103 328.524 49.4743 328.972 49.5223 329.548H47.9143C47.8823 329.34 47.7703 329.184 47.5783 329.08C47.3863 328.968 47.1143 328.912 46.7623 328.912C46.4423 328.912 46.2023 328.96 46.0423 329.056C45.8903 329.144 45.8143 329.272 45.8143 329.44C45.8143 329.584 45.8783 329.7 46.0063 329.788C46.1343 329.868 46.3463 329.94 46.6423 330.004L47.7463 330.232C48.3623 330.36 48.8263 330.6 49.1383 330.952C49.4583 331.296 49.6183 331.704 49.6183 332.176C49.6183 332.776 49.3823 333.244 48.9103 333.58C48.4463 333.908 47.7863 334.072 46.9303 334.072ZM50.5052 333.952V325.312H52.3052V333.952H50.5052ZM54.7652 333.952V330.16C54.7652 329.824 54.6772 329.572 54.5012 329.404C54.3332 329.236 54.0852 329.152 53.7572 329.152C53.4772 329.152 53.2252 329.216 53.0012 329.344C52.7852 329.472 52.6132 329.648 52.4852 329.872C52.3652 330.096 52.3052 330.36 52.3052 330.664L52.1492 329.188C52.3492 328.74 52.6412 328.384 53.0252 328.12C53.4172 327.848 53.8972 327.712 54.4652 327.712C55.1452 327.712 55.6652 327.904 56.0252 328.288C56.3852 328.664 56.5652 329.172 56.5652 329.812V333.952H54.7652ZM60.8148 334.072C60.1348 334.072 59.5428 333.94 59.0388 333.676C58.5348 333.404 58.1428 333.028 57.8628 332.548C57.5908 332.068 57.4548 331.516 57.4548 330.892C57.4548 330.26 57.5908 329.708 57.8628 329.236C58.1428 328.756 58.5308 328.384 59.0268 328.12C59.5228 327.848 60.0988 327.712 60.7548 327.712C61.3868 327.712 61.9348 327.84 62.3988 328.096C62.8628 328.352 63.2228 328.708 63.4788 329.164C63.7348 329.62 63.8628 330.156 63.8628 330.772C63.8628 330.9 63.8588 331.02 63.8508 331.132C63.8428 331.236 63.8308 331.336 63.8148 331.432H58.5108V330.244H62.3628L62.0508 330.46C62.0508 329.964 61.9308 329.6 61.6908 329.368C61.4588 329.128 61.1388 329.008 60.7308 329.008C60.2588 329.008 59.8908 329.168 59.6268 329.488C59.3708 329.808 59.2428 330.288 59.2428 330.928C59.2428 331.552 59.3708 332.016 59.6268 332.32C59.8908 332.624 60.2828 332.776 60.8028 332.776C61.0908 332.776 61.3388 332.728 61.5468 332.632C61.7548 332.536 61.9108 332.38 62.0148 332.164H63.7068C63.5068 332.756 63.1628 333.224 62.6748 333.568C62.1948 333.904 61.5748 334.072 60.8148 334.072ZM67.3561 334.072C66.4601 334.072 65.7481 333.892 65.2201 333.532C64.6921 333.172 64.4041 332.676 64.3561 332.044H65.9641C66.0041 332.316 66.1401 332.524 66.3721 332.668C66.6121 332.804 66.9401 332.872 67.3561 332.872C67.7321 332.872 68.0041 332.82 68.1721 332.716C68.3481 332.604 68.4361 332.448 68.4361 332.248C68.4361 332.096 68.3841 331.98 68.2801 331.9C68.1841 331.812 68.0041 331.74 67.7401 331.684L66.7561 331.48C66.0281 331.328 65.4921 331.1 65.1481 330.796C64.8041 330.484 64.6321 330.084 64.6321 329.596C64.6321 329.004 64.8601 328.544 65.3161 328.216C65.7721 327.88 66.4081 327.712 67.2241 327.712C68.0321 327.712 68.6761 327.876 69.1561 328.204C69.6361 328.524 69.9001 328.972 69.9481 329.548H68.3401C68.3081 329.34 68.1961 329.184 68.0041 329.08C67.8121 328.968 67.5401 328.912 67.1881 328.912C66.8681 328.912 66.6281 328.96 66.4681 329.056C66.3161 329.144 66.2401 329.272 66.2401 329.44C66.2401 329.584 66.3041 329.7 66.4321 329.788C66.5601 329.868 66.7721 329.94 67.0681 330.004L68.1721 330.232C68.7881 330.36 69.2521 330.6 69.5641 330.952C69.8841 331.296 70.0441 331.704 70.0441 332.176C70.0441 332.776 69.8081 333.244 69.3361 333.58C68.8721 333.908 68.2121 334.072 67.3561 334.072ZM70.1594 334.912L73.3394 324.712H74.8994L71.7194 334.912H70.1594ZM75.7664 336.412L77.4584 332.668L77.7704 332.152L79.3544 327.832H81.2744L77.5664 336.412H75.7664ZM77.0624 333.832L74.7104 327.832H76.6544L78.5864 333.304L77.0624 333.832ZM84.6625 334.072C83.9825 334.072 83.3905 333.94 82.8865 333.676C82.3825 333.404 81.9905 333.028 81.7105 332.548C81.4385 332.068 81.3025 331.516 81.3025 330.892C81.3025 330.26 81.4385 329.708 81.7105 329.236C81.9905 328.756 82.3785 328.384 82.8745 328.12C83.3705 327.848 83.9465 327.712 84.6025 327.712C85.2345 327.712 85.7825 327.84 86.2465 328.096C86.7105 328.352 87.0705 328.708 87.3265 329.164C87.5825 329.62 87.7105 330.156 87.7105 330.772C87.7105 330.9 87.7065 331.02 87.6985 331.132C87.6905 331.236 87.6785 331.336 87.6625 331.432H82.3585V330.244H86.2105L85.8985 330.46C85.8985 329.964 85.7785 329.6 85.5385 329.368C85.3065 329.128 84.9865 329.008 84.5785 329.008C84.1065 329.008 83.7385 329.168 83.4745 329.488C83.2185 329.808 83.0905 330.288 83.0905 330.928C83.0905 331.552 83.2185 332.016 83.4745 332.32C83.7385 332.624 84.1305 332.776 84.6505 332.776C84.9385 332.776 85.1865 332.728 85.3945 332.632C85.6025 332.536 85.7585 332.38 85.8625 332.164H87.5545C87.3545 332.756 87.0105 333.224 86.5225 333.568C86.0425 333.904 85.4225 334.072 84.6625 334.072ZM92.3962 333.952C92.3482 333.776 92.3122 333.588 92.2882 333.388C92.2722 333.188 92.2642 332.956 92.2642 332.692H92.2162V329.8C92.2162 329.552 92.1322 329.36 91.9642 329.224C91.8042 329.08 91.5642 329.008 91.2442 329.008C90.9402 329.008 90.6962 329.06 90.5122 329.164C90.3362 329.268 90.2202 329.42 90.1642 329.62H88.4482C88.5282 329.068 88.8122 328.612 89.3002 328.252C89.7882 327.892 90.4562 327.712 91.3042 327.712C92.1842 327.712 92.8562 327.908 93.3202 328.3C93.7842 328.692 94.0162 329.256 94.0162 329.992V332.692C94.0162 332.892 94.0282 333.096 94.0522 333.304C94.0842 333.504 94.1322 333.72 94.1962 333.952H92.3962ZM90.2602 334.072C89.6522 334.072 89.1682 333.92 88.8082 333.616C88.4482 333.304 88.2682 332.892 88.2682 332.38C88.2682 331.812 88.4802 331.356 88.9042 331.012C89.3362 330.66 89.9362 330.432 90.7042 330.328L92.4922 330.076V331.12L91.0042 331.348C90.6842 331.396 90.4482 331.484 90.2962 331.612C90.1442 331.74 90.0682 331.916 90.0682 332.14C90.0682 332.34 90.1402 332.492 90.2842 332.596C90.4282 332.7 90.6202 332.752 90.8602 332.752C91.2362 332.752 91.5562 332.652 91.8202 332.452C92.0842 332.244 92.2162 332.004 92.2162 331.732L92.3842 332.692C92.2082 333.148 91.9402 333.492 91.5802 333.724C91.2202 333.956 90.7802 334.072 90.2602 334.072ZM95.3997 333.952V327.832H97.1637V329.272H97.1997V333.952H95.3997ZM97.1997 330.76L97.0437 329.308C97.1877 328.788 97.4237 328.392 97.7517 328.12C98.0797 327.848 98.4877 327.712 98.9757 327.712C99.1277 327.712 99.2397 327.728 99.3117 327.76V329.44C99.2717 329.424 99.2157 329.416 99.1437 329.416C99.0717 329.408 98.9837 329.404 98.8797 329.404C98.3037 329.404 97.8797 329.508 97.6077 329.716C97.3357 329.916 97.1997 330.264 97.1997 330.76ZM20.152 349.06C19.032 349.06 18.136 348.812 17.464 348.316C16.792 347.812 16.4 347.104 16.288 346.192H18.064C18.12 346.656 18.344 347.024 18.736 347.296C19.128 347.56 19.628 347.692 20.236 347.692C20.732 347.692 21.112 347.604 21.376 347.428C21.648 347.252 21.784 347.016 21.784 346.72C21.784 346.44 21.704 346.216 21.544 346.048C21.384 345.872 21.108 345.732 20.716 345.628L19.108 345.184C18.284 344.952 17.68 344.636 17.296 344.236C16.92 343.828 16.732 343.32 16.732 342.712C16.732 342.192 16.864 341.744 17.128 341.368C17.4 340.984 17.78 340.692 18.268 340.492C18.756 340.284 19.328 340.18 19.984 340.18C20.992 340.18 21.796 340.42 22.396 340.9C22.996 341.372 23.336 342 23.416 342.784H21.64C21.56 342.36 21.364 342.048 21.052 341.848C20.748 341.648 20.356 341.548 19.876 341.548C19.46 341.548 19.128 341.628 18.88 341.788C18.632 341.948 18.508 342.164 18.508 342.436C18.508 342.644 18.576 342.836 18.712 343.012C18.848 343.18 19.132 343.324 19.564 343.444L21.172 343.888C22.02 344.12 22.628 344.44 22.996 344.848C23.372 345.248 23.56 345.756 23.56 346.372C23.56 347.236 23.26 347.9 22.66 348.364C22.06 348.828 21.224 349.06 20.152 349.06ZM28.2801 349.072C27.6961 349.072 27.2281 348.936 26.8761 348.664C26.5241 348.392 26.3161 348.02 26.2521 347.548L26.3481 347.536V351.412H24.5481V342.832H26.3121V344.188L26.2041 344.164C26.2921 343.716 26.5321 343.364 26.9241 343.108C27.3161 342.844 27.8001 342.712 28.3761 342.712C28.9281 342.712 29.4041 342.844 29.8041 343.108C30.2121 343.364 30.5241 343.728 30.7401 344.2C30.9641 344.672 31.0761 345.228 31.0761 345.868C31.0761 346.516 30.9601 347.08 30.7281 347.56C30.4961 348.04 30.1721 348.412 29.7561 348.676C29.3401 348.94 28.8481 349.072 28.2801 349.072ZM27.7761 347.632C28.2001 347.632 28.5441 347.48 28.8081 347.176C29.0721 346.872 29.2041 346.44 29.2041 345.88C29.2041 345.32 29.0681 344.892 28.7961 344.596C28.5321 344.3 28.1841 344.152 27.7521 344.152C27.3361 344.152 26.9921 344.304 26.7201 344.608C26.4561 344.904 26.3241 345.332 26.3241 345.892C26.3241 346.452 26.4561 346.884 26.7201 347.188C26.9921 347.484 27.3441 347.632 27.7761 347.632ZM35.0805 349.072C34.4005 349.072 33.8085 348.94 33.3045 348.676C32.8005 348.404 32.4085 348.028 32.1285 347.548C31.8565 347.068 31.7205 346.516 31.7205 345.892C31.7205 345.26 31.8565 344.708 32.1285 344.236C32.4085 343.756 32.7965 343.384 33.2925 343.12C33.7885 342.848 34.3645 342.712 35.0205 342.712C35.6525 342.712 36.2005 342.84 36.6645 343.096C37.1285 343.352 37.4885 343.708 37.7445 344.164C38.0005 344.62 38.1285 345.156 38.1285 345.772C38.1285 345.9 38.1245 346.02 38.1165 346.132C38.1085 346.236 38.0965 346.336 38.0805 346.432H32.7765V345.244H36.6285L36.3165 345.46C36.3165 344.964 36.1965 344.6 35.9565 344.368C35.7245 344.128 35.4045 344.008 34.9965 344.008C34.5245 344.008 34.1565 344.168 33.8925 344.488C33.6365 344.808 33.5085 345.288 33.5085 345.928C33.5085 346.552 33.6365 347.016 33.8925 347.32C34.1565 347.624 34.5485 347.776 35.0685 347.776C35.3565 347.776 35.6045 347.728 35.8125 347.632C36.0205 347.536 36.1765 347.38 36.2805 347.164H37.9725C37.7725 347.756 37.4285 348.224 36.9405 348.568C36.4605 348.904 35.8405 349.072 35.0805 349.072ZM42.0883 349.072C41.4083 349.072 40.8163 348.94 40.3123 348.676C39.8083 348.404 39.4163 348.028 39.1363 347.548C38.8643 347.068 38.7283 346.516 38.7283 345.892C38.7283 345.26 38.8643 344.708 39.1363 344.236C39.4163 343.756 39.8043 343.384 40.3003 343.12C40.7963 342.848 41.3723 342.712 42.0283 342.712C42.6603 342.712 43.2083 342.84 43.6723 343.096C44.1363 343.352 44.4963 343.708 44.7523 344.164C45.0083 344.62 45.1363 345.156 45.1363 345.772C45.1363 345.9 45.1323 346.02 45.1243 346.132C45.1163 346.236 45.1043 346.336 45.0883 346.432H39.7843V345.244H43.6363L43.3243 345.46C43.3243 344.964 43.2043 344.6 42.9643 344.368C42.7323 344.128 42.4123 344.008 42.0043 344.008C41.5323 344.008 41.1643 344.168 40.9003 344.488C40.6443 344.808 40.5163 345.288 40.5163 345.928C40.5163 346.552 40.6443 347.016 40.9003 347.32C41.1643 347.624 41.5563 347.776 42.0763 347.776C42.3643 347.776 42.6123 347.728 42.8203 347.632C43.0283 347.536 43.1843 347.38 43.2883 347.164H44.9803C44.7803 347.756 44.4363 348.224 43.9483 348.568C43.4683 348.904 42.8483 349.072 42.0883 349.072ZM50.5247 348.952V347.596L50.6447 347.62C50.5647 348.06 50.3247 348.412 49.9247 348.676C49.5327 348.94 49.0607 349.072 48.5087 349.072C47.9487 349.072 47.4607 348.944 47.0447 348.688C46.6367 348.424 46.3207 348.056 46.0967 347.584C45.8727 347.112 45.7607 346.556 45.7607 345.916C45.7607 345.268 45.8767 344.704 46.1087 344.224C46.3407 343.744 46.6647 343.372 47.0807 343.108C47.5047 342.844 47.9967 342.712 48.5567 342.712C49.1407 342.712 49.6127 342.848 49.9727 343.12C50.3407 343.392 50.5567 343.764 50.6207 344.236L50.4887 344.248V340.312H52.2887V348.952H50.5247ZM49.0847 347.632C49.5087 347.632 49.8527 347.484 50.1167 347.188C50.3807 346.884 50.5127 346.452 50.5127 345.892C50.5127 345.332 50.3767 344.904 50.1047 344.608C49.8407 344.304 49.4927 344.152 49.0607 344.152C48.6447 344.152 48.3007 344.304 48.0287 344.608C47.7647 344.912 47.6327 345.344 47.6327 345.904C47.6327 346.464 47.7647 346.892 48.0287 347.188C48.3007 347.484 48.6527 347.632 49.0847 347.632ZM56.013 348.952V340.312H57.813V348.952H56.013ZM59.2473 348.952V342.832H61.0473V348.952H59.2473ZM59.1873 342.016V340.072H61.1073V342.016H59.1873ZM62.4817 348.952V342.832H64.2457V344.272H64.2817V348.952H62.4817ZM66.5977 348.952V345.064C66.5977 344.752 66.5137 344.524 66.3457 344.38C66.1857 344.228 65.9577 344.152 65.6617 344.152C65.4057 344.152 65.1697 344.212 64.9537 344.332C64.7457 344.444 64.5817 344.608 64.4617 344.824C64.3417 345.032 64.2817 345.28 64.2817 345.568L64.1257 344.188C64.3257 343.74 64.6137 343.384 64.9897 343.12C65.3737 342.848 65.8337 342.712 66.3697 342.712C67.0097 342.712 67.5057 342.892 67.8577 343.252C68.2177 343.612 68.3977 344.064 68.3977 344.608V348.952H66.5977ZM70.7137 348.952V345.064C70.7137 344.752 70.6297 344.524 70.4617 344.38C70.3017 344.228 70.0737 344.152 69.7777 344.152C69.5217 344.152 69.2857 344.212 69.0697 344.332C68.8617 344.444 68.6977 344.608 68.5777 344.824C68.4577 345.032 68.3977 345.28 68.3977 345.568L68.1217 344.188C68.3217 343.74 68.6177 343.384 69.0097 343.12C69.4097 342.848 69.8897 342.712 70.4497 342.712C71.1137 342.712 71.6217 342.9 71.9737 343.276C72.3337 343.644 72.5137 344.128 72.5137 344.728V348.952H70.7137ZM73.8138 348.952V342.832H75.6138V348.952H73.8138ZM73.7537 342.016V340.072H75.6738V342.016H73.7537ZM79.8584 349.084C79.0744 349.084 78.4904 348.896 78.1064 348.52C77.7304 348.136 77.5424 347.556 77.5424 346.78V341.464L79.3424 340.792V346.84C79.3424 347.112 79.4184 347.316 79.5704 347.452C79.7224 347.588 79.9584 347.656 80.2784 347.656C80.3984 347.656 80.5104 347.644 80.6144 347.62C80.7184 347.596 80.8224 347.568 80.9264 347.536V348.904C80.8224 348.96 80.6744 349.004 80.4824 349.036C80.2984 349.068 80.0904 349.084 79.8584 349.084ZM76.4024 344.2V342.832H80.9264V344.2H76.4024ZM87.1463 349.072C86.5383 349.072 85.9903 348.964 85.5023 348.748C85.0223 348.524 84.6303 348.2 84.3263 347.776C84.0303 347.344 83.8583 346.82 83.8103 346.204H85.6463C85.7103 346.7 85.8623 347.068 86.1023 347.308C86.3423 347.54 86.6663 347.656 87.0743 347.656C87.4263 347.656 87.7183 347.552 87.9503 347.344C88.1903 347.136 88.3103 346.832 88.3103 346.432C88.3103 346.048 88.1943 345.74 87.9623 345.508C87.7383 345.268 87.3543 345.148 86.8103 345.148H86.0423V343.756H86.7743C87.2463 343.756 87.5863 343.652 87.7943 343.444C88.0023 343.236 88.1063 342.972 88.1063 342.652C88.1063 342.348 88.0263 342.1 87.8663 341.908C87.7063 341.708 87.4343 341.608 87.0503 341.608C86.7223 341.608 86.4383 341.708 86.1983 341.908C85.9583 342.108 85.8103 342.412 85.7543 342.82H83.9063C83.9783 342.276 84.1503 341.808 84.4223 341.416C84.6943 341.024 85.0583 340.724 85.5143 340.516C85.9703 340.3 86.5023 340.192 87.1103 340.192C87.7183 340.192 88.2383 340.288 88.6703 340.48C89.1103 340.664 89.4503 340.928 89.6903 341.272C89.9303 341.616 90.0503 342.028 90.0503 342.508C90.0503 342.908 89.9583 343.26 89.7743 343.564C89.5903 343.868 89.3583 344.104 89.0783 344.272C88.8063 344.44 88.5303 344.524 88.2503 344.524L88.2383 344.272C88.6623 344.272 89.0263 344.376 89.3303 344.584C89.6343 344.784 89.8663 345.056 90.0263 345.4C90.1863 345.736 90.2663 346.112 90.2663 346.528C90.2663 347.048 90.1303 347.5 89.8583 347.884C89.5863 348.268 89.2143 348.564 88.7423 348.772C88.2703 348.972 87.7383 349.072 87.1463 349.072ZM94.0827 349.072C93.1947 349.072 92.4667 348.844 91.8987 348.388C91.3307 347.932 90.9787 347.292 90.8427 346.468H92.6787C92.7427 346.836 92.9027 347.128 93.1587 347.344C93.4147 347.552 93.7067 347.656 94.0347 347.656C94.4107 347.656 94.7107 347.528 94.9347 347.272C95.1667 347.008 95.2827 346.612 95.2827 346.084C95.2827 345.58 95.1747 345.196 94.9587 344.932C94.7427 344.66 94.4467 344.524 94.0707 344.524C93.8547 344.524 93.6507 344.576 93.4587 344.68C93.2667 344.776 93.1067 344.936 92.9787 345.16H91.2987L91.7427 340.312H96.7107V341.728H92.3907L93.3747 341.596L93.1587 344.296L92.5587 344.212C92.7667 343.884 93.0187 343.636 93.3147 343.468C93.6187 343.292 94.0027 343.204 94.4667 343.204C95.0187 343.204 95.5027 343.324 95.9187 343.564C96.3347 343.804 96.6587 344.14 96.8907 344.572C97.1227 345.004 97.2387 345.516 97.2387 346.108C97.2387 346.732 97.1067 347.264 96.8427 347.704C96.5787 348.144 96.2107 348.484 95.7387 348.724C95.2667 348.956 94.7147 349.072 94.0827 349.072ZM98.2942 348.952V342.832H100.058V344.272H100.094V348.952H98.2942ZM102.41 348.952V345.064C102.41 344.752 102.326 344.524 102.158 344.38C101.998 344.228 101.77 344.152 101.474 344.152C101.218 344.152 100.982 344.212 100.766 344.332C100.558 344.444 100.394 344.608 100.274 344.824C100.154 345.032 100.094 345.28 100.094 345.568L99.9382 344.188C100.138 343.74 100.426 343.384 100.802 343.12C101.186 342.848 101.646 342.712 102.182 342.712C102.822 342.712 103.318 342.892 103.67 343.252C104.03 343.612 104.21 344.064 104.21 344.608V348.952H102.41ZM106.526 348.952V345.064C106.526 344.752 106.442 344.524 106.274 344.38C106.114 344.228 105.886 344.152 105.59 344.152C105.334 344.152 105.098 344.212 104.882 344.332C104.674 344.444 104.51 344.608 104.39 344.824C104.27 345.032 104.21 345.28 104.21 345.568L103.934 344.188C104.134 343.74 104.43 343.384 104.822 343.12C105.222 342.848 105.702 342.712 106.262 342.712C106.926 342.712 107.434 342.9 107.786 343.276C108.146 343.644 108.326 344.128 108.326 344.728V348.952H106.526ZM113.429 349.072C112.845 349.072 112.377 348.936 112.025 348.664C111.673 348.392 111.465 348.02 111.401 347.548L111.497 347.536V351.412H109.697V342.832H111.461V344.188L111.353 344.164C111.441 343.716 111.681 343.364 112.073 343.108C112.465 342.844 112.949 342.712 113.525 342.712C114.077 342.712 114.553 342.844 114.953 343.108C115.361 343.364 115.673 343.728 115.889 344.2C116.113 344.672 116.225 345.228 116.225 345.868C116.225 346.516 116.109 347.08 115.877 347.56C115.645 348.04 115.321 348.412 114.905 348.676C114.489 348.94 113.997 349.072 113.429 349.072ZM112.925 347.632C113.349 347.632 113.693 347.48 113.957 347.176C114.221 346.872 114.353 346.44 114.353 345.88C114.353 345.32 114.217 344.892 113.945 344.596C113.681 344.3 113.333 344.152 112.901 344.152C112.485 344.152 112.141 344.304 111.869 344.608C111.605 344.904 111.473 345.332 111.473 345.892C111.473 346.452 111.605 346.884 111.869 347.188C112.141 347.484 112.493 347.632 112.925 347.632ZM117.232 348.952V340.312H119.032V348.952H117.232ZM121.492 348.952V345.16C121.492 344.824 121.404 344.572 121.228 344.404C121.06 344.236 120.812 344.152 120.484 344.152C120.204 344.152 119.952 344.216 119.728 344.344C119.512 344.472 119.34 344.648 119.212 344.872C119.092 345.096 119.032 345.36 119.032 345.664L118.876 344.188C119.076 343.74 119.368 343.384 119.752 343.12C120.144 342.848 120.624 342.712 121.192 342.712C121.872 342.712 122.392 342.904 122.752 343.288C123.112 343.664 123.292 344.172 123.292 344.812V348.952H121.492Z" fill="#F9F9F9"/>
                                </g>
                            </svg>
                            {{-- Busy  --}}
                            {{-- The highway: 20,000 cars/day, 50 crashes/year, 50mph. --}}
                            <svg id="route-highway" overflow="visible" x="505" y="-2" width="238" height="634" viewBox="0 0 238 634" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.92287 633.031C8.75621 615.531 19.2229 573.231 38.4229 544.031C62.4229 507.531 89.9229 482.031 96.9229 435.531C116.923 363.031 135.423 299.531 167.423 202.531C195.923 96.0312 211.423 68.0312 217.423 0.53125" stroke-width="12" stroke="#464CA9" pathLength="1" class="hero-route__line"/>
                                <g class="hero-route__label">
                                <rect x="94.9229" y="205.531" width="143" height="67" rx="8" fill="#464CA9"/>
                                <path d="M111.223 227.531V226.091C112.015 225.443 112.675 224.887 113.203 224.423C113.739 223.951 114.163 223.535 114.475 223.175C114.795 222.815 115.023 222.487 115.159 222.191C115.295 221.895 115.363 221.599 115.363 221.303C115.363 220.951 115.267 220.679 115.075 220.487C114.891 220.287 114.631 220.187 114.295 220.187C113.943 220.187 113.651 220.295 113.419 220.511C113.187 220.727 113.043 221.023 112.987 221.399H111.139C111.227 220.583 111.559 219.943 112.135 219.479C112.711 219.007 113.455 218.771 114.367 218.771C115.295 218.771 116.019 219.011 116.539 219.491C117.059 219.963 117.319 220.623 117.319 221.471C117.319 221.871 117.251 222.255 117.115 222.623C116.987 222.991 116.771 223.371 116.467 223.763C116.163 224.155 115.747 224.587 115.219 225.059C114.699 225.523 114.047 226.055 113.263 226.655L112.819 226.115H117.487V227.531H111.223ZM121.753 227.651C121.033 227.651 120.389 227.463 119.821 227.087C119.261 226.703 118.821 226.175 118.501 225.503C118.181 224.823 118.021 224.047 118.021 223.175C118.021 222.303 118.181 221.539 118.501 220.883C118.821 220.219 119.261 219.703 119.821 219.335C120.389 218.959 121.033 218.771 121.753 218.771C122.481 218.771 123.125 218.959 123.685 219.335C124.245 219.703 124.685 220.219 125.005 220.883C125.325 221.539 125.485 222.303 125.485 223.175C125.485 224.055 125.325 224.831 125.005 225.503C124.685 226.175 124.241 226.703 123.673 227.087C123.113 227.463 122.473 227.651 121.753 227.651ZM121.753 226.115C122.161 226.115 122.497 225.979 122.761 225.707C123.025 225.435 123.221 225.075 123.349 224.627C123.477 224.179 123.541 223.691 123.541 223.163C123.541 222.635 123.477 222.155 123.349 221.723C123.221 221.291 123.025 220.947 122.761 220.691C122.497 220.435 122.161 220.307 121.753 220.307C121.345 220.307 121.009 220.439 120.745 220.703C120.481 220.959 120.285 221.303 120.157 221.735C120.029 222.167 119.965 222.643 119.965 223.163C119.965 223.699 120.029 224.191 120.157 224.639C120.285 225.087 120.481 225.447 120.745 225.719C121.017 225.983 121.353 226.115 121.753 226.115ZM125.964 229.547V228.671C126.34 228.559 126.584 228.395 126.696 228.179C126.808 227.963 126.864 227.683 126.864 227.339L127.596 227.531H125.94V225.551H127.92V226.955C127.92 227.587 127.772 228.131 127.476 228.587C127.18 229.043 126.676 229.363 125.964 229.547ZM132.148 227.651C131.428 227.651 130.784 227.463 130.216 227.087C129.656 226.703 129.216 226.175 128.896 225.503C128.576 224.823 128.416 224.047 128.416 223.175C128.416 222.303 128.576 221.539 128.896 220.883C129.216 220.219 129.656 219.703 130.216 219.335C130.784 218.959 131.428 218.771 132.148 218.771C132.876 218.771 133.52 218.959 134.08 219.335C134.64 219.703 135.08 220.219 135.4 220.883C135.72 221.539 135.88 222.303 135.88 223.175C135.88 224.055 135.72 224.831 135.4 225.503C135.08 226.175 134.636 226.703 134.068 227.087C133.508 227.463 132.868 227.651 132.148 227.651ZM132.148 226.115C132.556 226.115 132.892 225.979 133.156 225.707C133.42 225.435 133.616 225.075 133.744 224.627C133.872 224.179 133.936 223.691 133.936 223.163C133.936 222.635 133.872 222.155 133.744 221.723C133.616 221.291 133.42 220.947 133.156 220.691C132.892 220.435 132.556 220.307 132.148 220.307C131.74 220.307 131.404 220.439 131.14 220.703C130.876 220.959 130.68 221.303 130.552 221.735C130.424 222.167 130.36 222.643 130.36 223.163C130.36 223.699 130.424 224.191 130.552 224.639C130.68 225.087 130.876 225.447 131.14 225.719C131.412 225.983 131.748 226.115 132.148 226.115ZM140.456 227.651C139.736 227.651 139.092 227.463 138.524 227.087C137.964 226.703 137.524 226.175 137.204 225.503C136.884 224.823 136.724 224.047 136.724 223.175C136.724 222.303 136.884 221.539 137.204 220.883C137.524 220.219 137.964 219.703 138.524 219.335C139.092 218.959 139.736 218.771 140.456 218.771C141.184 218.771 141.828 218.959 142.388 219.335C142.948 219.703 143.388 220.219 143.708 220.883C144.028 221.539 144.188 222.303 144.188 223.175C144.188 224.055 144.028 224.831 143.708 225.503C143.388 226.175 142.944 226.703 142.376 227.087C141.816 227.463 141.176 227.651 140.456 227.651ZM140.456 226.115C140.864 226.115 141.2 225.979 141.464 225.707C141.728 225.435 141.924 225.075 142.052 224.627C142.18 224.179 142.244 223.691 142.244 223.163C142.244 222.635 142.18 222.155 142.052 221.723C141.924 221.291 141.728 220.947 141.464 220.691C141.2 220.435 140.864 220.307 140.456 220.307C140.048 220.307 139.712 220.439 139.448 220.703C139.184 220.959 138.988 221.303 138.86 221.735C138.732 222.167 138.668 222.643 138.668 223.163C138.668 223.699 138.732 224.191 138.86 224.639C138.988 225.087 139.184 225.447 139.448 225.719C139.72 225.983 140.056 226.115 140.456 226.115ZM148.765 227.651C148.045 227.651 147.401 227.463 146.833 227.087C146.273 226.703 145.833 226.175 145.513 225.503C145.193 224.823 145.033 224.047 145.033 223.175C145.033 222.303 145.193 221.539 145.513 220.883C145.833 220.219 146.273 219.703 146.833 219.335C147.401 218.959 148.045 218.771 148.765 218.771C149.493 218.771 150.137 218.959 150.697 219.335C151.257 219.703 151.697 220.219 152.017 220.883C152.337 221.539 152.497 222.303 152.497 223.175C152.497 224.055 152.337 224.831 152.017 225.503C151.697 226.175 151.253 226.703 150.685 227.087C150.125 227.463 149.485 227.651 148.765 227.651ZM148.765 226.115C149.173 226.115 149.509 225.979 149.773 225.707C150.037 225.435 150.233 225.075 150.361 224.627C150.489 224.179 150.553 223.691 150.553 223.163C150.553 222.635 150.489 222.155 150.361 221.723C150.233 221.291 150.037 220.947 149.773 220.691C149.509 220.435 149.173 220.307 148.765 220.307C148.357 220.307 148.021 220.439 147.757 220.703C147.493 220.959 147.297 221.303 147.169 221.735C147.041 222.167 146.977 222.643 146.977 223.163C146.977 223.699 147.041 224.191 147.169 224.639C147.297 225.087 147.493 225.447 147.757 225.719C148.029 225.983 148.365 226.115 148.765 226.115ZM158.63 227.651C157.99 227.651 157.426 227.515 156.938 227.243C156.45 226.971 156.066 226.595 155.786 226.115C155.514 225.635 155.378 225.087 155.378 224.471C155.378 223.855 155.514 223.307 155.786 222.827C156.066 222.347 156.45 221.971 156.938 221.699C157.426 221.427 157.99 221.291 158.63 221.291C159.166 221.291 159.646 221.391 160.07 221.591C160.502 221.783 160.854 222.051 161.126 222.395C161.406 222.739 161.586 223.143 161.666 223.607H159.926C159.838 223.311 159.678 223.087 159.446 222.935C159.222 222.783 158.958 222.707 158.654 222.707C158.366 222.707 158.114 222.779 157.898 222.923C157.69 223.067 157.53 223.271 157.418 223.535C157.306 223.799 157.25 224.111 157.25 224.471C157.25 224.831 157.306 225.143 157.418 225.407C157.53 225.671 157.69 225.875 157.898 226.019C158.114 226.163 158.366 226.235 158.654 226.235C158.958 226.235 159.222 226.159 159.446 226.007C159.678 225.855 159.838 225.631 159.926 225.335H161.666C161.586 225.799 161.406 226.203 161.126 226.547C160.854 226.891 160.502 227.163 160.07 227.363C159.646 227.555 159.166 227.651 158.63 227.651ZM166.331 227.531C166.283 227.355 166.247 227.167 166.223 226.967C166.207 226.767 166.199 226.535 166.199 226.271H166.151V223.379C166.151 223.131 166.067 222.939 165.899 222.803C165.739 222.659 165.499 222.587 165.179 222.587C164.875 222.587 164.631 222.639 164.447 222.743C164.271 222.847 164.155 222.999 164.099 223.199H162.383C162.463 222.647 162.747 222.191 163.235 221.831C163.723 221.471 164.391 221.291 165.239 221.291C166.119 221.291 166.791 221.487 167.255 221.879C167.719 222.271 167.951 222.835 167.951 223.571V226.271C167.951 226.471 167.963 226.675 167.987 226.883C168.019 227.083 168.067 227.299 168.131 227.531H166.331ZM164.195 227.651C163.587 227.651 163.103 227.499 162.743 227.195C162.383 226.883 162.203 226.471 162.203 225.959C162.203 225.391 162.415 224.935 162.839 224.591C163.271 224.239 163.871 224.011 164.639 223.907L166.427 223.655V224.699L164.939 224.927C164.619 224.975 164.383 225.063 164.231 225.191C164.079 225.319 164.003 225.495 164.003 225.719C164.003 225.919 164.075 226.071 164.219 226.175C164.363 226.279 164.555 226.331 164.795 226.331C165.171 226.331 165.491 226.231 165.755 226.031C166.019 225.823 166.151 225.583 166.151 225.311L166.319 226.271C166.143 226.727 165.875 227.071 165.515 227.303C165.155 227.535 164.715 227.651 164.195 227.651ZM169.334 227.531V221.411H171.098V222.851H171.134V227.531H169.334ZM171.134 224.339L170.978 222.887C171.122 222.367 171.358 221.971 171.686 221.699C172.014 221.427 172.422 221.291 172.91 221.291C173.062 221.291 173.174 221.307 173.246 221.339V223.019C173.206 223.003 173.15 222.995 173.078 222.995C173.006 222.987 172.918 222.983 172.814 222.983C172.238 222.983 171.814 223.087 171.542 223.295C171.27 223.495 171.134 223.843 171.134 224.339ZM176.517 227.651C175.621 227.651 174.909 227.471 174.381 227.111C173.853 226.751 173.565 226.255 173.517 225.623H175.125C175.165 225.895 175.301 226.103 175.533 226.247C175.773 226.383 176.101 226.451 176.517 226.451C176.893 226.451 177.165 226.399 177.333 226.295C177.509 226.183 177.597 226.027 177.597 225.827C177.597 225.675 177.545 225.559 177.441 225.479C177.345 225.391 177.165 225.319 176.901 225.263L175.917 225.059C175.189 224.907 174.653 224.679 174.309 224.375C173.965 224.063 173.793 223.663 173.793 223.175C173.793 222.583 174.021 222.123 174.477 221.795C174.933 221.459 175.569 221.291 176.385 221.291C177.193 221.291 177.837 221.455 178.317 221.783C178.797 222.103 179.061 222.551 179.109 223.127H177.501C177.469 222.919 177.357 222.763 177.165 222.659C176.973 222.547 176.701 222.491 176.349 222.491C176.029 222.491 175.789 222.539 175.629 222.635C175.477 222.723 175.401 222.851 175.401 223.019C175.401 223.163 175.465 223.279 175.593 223.367C175.721 223.447 175.933 223.519 176.229 223.583L177.333 223.811C177.949 223.939 178.413 224.179 178.725 224.531C179.045 224.875 179.205 225.283 179.205 225.755C179.205 226.355 178.969 226.823 178.497 227.159C178.033 227.487 177.373 227.651 176.517 227.651ZM179.321 228.491L182.501 218.291H184.061L180.881 228.491H179.321ZM188.537 227.531V226.175L188.657 226.199C188.577 226.639 188.337 226.991 187.937 227.255C187.545 227.519 187.073 227.651 186.521 227.651C185.961 227.651 185.473 227.523 185.057 227.267C184.649 227.003 184.333 226.635 184.109 226.163C183.885 225.691 183.773 225.135 183.773 224.495C183.773 223.847 183.889 223.283 184.121 222.803C184.353 222.323 184.677 221.951 185.093 221.687C185.517 221.423 186.009 221.291 186.569 221.291C187.153 221.291 187.625 221.427 187.985 221.699C188.353 221.971 188.569 222.343 188.633 222.815L188.501 222.827V218.891H190.301V227.531H188.537ZM187.097 226.211C187.521 226.211 187.865 226.063 188.129 225.767C188.393 225.463 188.525 225.031 188.525 224.471C188.525 223.911 188.389 223.483 188.117 223.187C187.853 222.883 187.505 222.731 187.073 222.731C186.657 222.731 186.313 222.883 186.041 223.187C185.777 223.491 185.645 223.923 185.645 224.483C185.645 225.043 185.777 225.471 186.041 225.767C186.313 226.063 186.665 226.211 187.097 226.211ZM195.593 227.531C195.545 227.355 195.509 227.167 195.485 226.967C195.469 226.767 195.461 226.535 195.461 226.271H195.413V223.379C195.413 223.131 195.329 222.939 195.161 222.803C195.001 222.659 194.761 222.587 194.441 222.587C194.137 222.587 193.893 222.639 193.709 222.743C193.533 222.847 193.417 222.999 193.361 223.199H191.645C191.725 222.647 192.009 222.191 192.497 221.831C192.985 221.471 193.653 221.291 194.501 221.291C195.381 221.291 196.053 221.487 196.517 221.879C196.981 222.271 197.213 222.835 197.213 223.571V226.271C197.213 226.471 197.225 226.675 197.249 226.883C197.281 227.083 197.329 227.299 197.393 227.531H195.593ZM193.457 227.651C192.849 227.651 192.365 227.499 192.005 227.195C191.645 226.883 191.465 226.471 191.465 225.959C191.465 225.391 191.677 224.935 192.101 224.591C192.533 224.239 193.133 224.011 193.901 223.907L195.689 223.655V224.699L194.201 224.927C193.881 224.975 193.645 225.063 193.493 225.191C193.341 225.319 193.265 225.495 193.265 225.719C193.265 225.919 193.337 226.071 193.481 226.175C193.625 226.279 193.817 226.331 194.057 226.331C194.433 226.331 194.753 226.231 195.017 226.031C195.281 225.823 195.413 225.583 195.413 225.311L195.581 226.271C195.405 226.727 195.137 227.071 194.777 227.303C194.417 227.535 193.977 227.651 193.457 227.651ZM198.51 229.991L200.202 226.247L200.514 225.731L202.098 221.411H204.018L200.31 229.991H198.51ZM199.806 227.411L197.454 221.411H199.398L201.33 226.883L199.806 227.411ZM114.451 242.651C113.563 242.651 112.835 242.423 112.267 241.967C111.699 241.511 111.347 240.871 111.211 240.047H113.047C113.111 240.415 113.271 240.707 113.527 240.923C113.783 241.131 114.075 241.235 114.403 241.235C114.779 241.235 115.079 241.107 115.303 240.851C115.535 240.587 115.651 240.191 115.651 239.663C115.651 239.159 115.543 238.775 115.327 238.511C115.111 238.239 114.815 238.103 114.439 238.103C114.223 238.103 114.019 238.155 113.827 238.259C113.635 238.355 113.475 238.515 113.347 238.739H111.667L112.111 233.891H117.079V235.307H112.759L113.743 235.175L113.527 237.875L112.927 237.791C113.135 237.463 113.387 237.215 113.683 237.047C113.987 236.871 114.371 236.783 114.835 236.783C115.387 236.783 115.871 236.903 116.287 237.143C116.703 237.383 117.027 237.719 117.259 238.151C117.491 238.583 117.607 239.095 117.607 239.687C117.607 240.311 117.475 240.843 117.211 241.283C116.947 241.723 116.579 242.063 116.107 242.303C115.635 242.535 115.083 242.651 114.451 242.651ZM122.034 242.651C121.314 242.651 120.67 242.463 120.102 242.087C119.542 241.703 119.102 241.175 118.782 240.503C118.462 239.823 118.302 239.047 118.302 238.175C118.302 237.303 118.462 236.539 118.782 235.883C119.102 235.219 119.542 234.703 120.102 234.335C120.67 233.959 121.314 233.771 122.034 233.771C122.762 233.771 123.406 233.959 123.966 234.335C124.526 234.703 124.966 235.219 125.286 235.883C125.606 236.539 125.766 237.303 125.766 238.175C125.766 239.055 125.606 239.831 125.286 240.503C124.966 241.175 124.522 241.703 123.954 242.087C123.394 242.463 122.754 242.651 122.034 242.651ZM122.034 241.115C122.442 241.115 122.778 240.979 123.042 240.707C123.306 240.435 123.502 240.075 123.63 239.627C123.758 239.179 123.822 238.691 123.822 238.163C123.822 237.635 123.758 237.155 123.63 236.723C123.502 236.291 123.306 235.947 123.042 235.691C122.778 235.435 122.442 235.307 122.034 235.307C121.626 235.307 121.29 235.439 121.026 235.703C120.762 235.959 120.566 236.303 120.438 236.735C120.31 237.167 120.246 237.643 120.246 238.163C120.246 238.699 120.31 239.191 120.438 239.639C120.566 240.087 120.762 240.447 121.026 240.719C121.298 240.983 121.634 241.115 122.034 241.115ZM131.899 242.651C131.259 242.651 130.695 242.515 130.207 242.243C129.719 241.971 129.335 241.595 129.055 241.115C128.783 240.635 128.647 240.087 128.647 239.471C128.647 238.855 128.783 238.307 129.055 237.827C129.335 237.347 129.719 236.971 130.207 236.699C130.695 236.427 131.259 236.291 131.899 236.291C132.435 236.291 132.915 236.391 133.339 236.591C133.771 236.783 134.123 237.051 134.395 237.395C134.675 237.739 134.855 238.143 134.935 238.607H133.195C133.107 238.311 132.947 238.087 132.715 237.935C132.491 237.783 132.227 237.707 131.923 237.707C131.635 237.707 131.383 237.779 131.167 237.923C130.959 238.067 130.799 238.271 130.687 238.535C130.575 238.799 130.519 239.111 130.519 239.471C130.519 239.831 130.575 240.143 130.687 240.407C130.799 240.671 130.959 240.875 131.167 241.019C131.383 241.163 131.635 241.235 131.923 241.235C132.227 241.235 132.491 241.159 132.715 241.007C132.947 240.855 133.107 240.631 133.195 240.335H134.935C134.855 240.799 134.675 241.203 134.395 241.547C134.123 241.891 133.771 242.163 133.339 242.363C132.915 242.555 132.435 242.651 131.899 242.651ZM135.866 242.531V236.411H137.63V237.851H137.666V242.531H135.866ZM137.666 239.339L137.51 237.887C137.654 237.367 137.89 236.971 138.218 236.699C138.546 236.427 138.954 236.291 139.442 236.291C139.594 236.291 139.706 236.307 139.778 236.339V238.019C139.738 238.003 139.682 237.995 139.61 237.995C139.538 237.987 139.45 237.983 139.346 237.983C138.77 237.983 138.346 238.087 138.074 238.295C137.802 238.495 137.666 238.843 137.666 239.339ZM144.276 242.531C144.228 242.355 144.192 242.167 144.168 241.967C144.152 241.767 144.144 241.535 144.144 241.271H144.096V238.379C144.096 238.131 144.012 237.939 143.844 237.803C143.684 237.659 143.444 237.587 143.124 237.587C142.82 237.587 142.576 237.639 142.392 237.743C142.216 237.847 142.1 237.999 142.044 238.199H140.328C140.408 237.647 140.692 237.191 141.18 236.831C141.668 236.471 142.336 236.291 143.184 236.291C144.064 236.291 144.736 236.487 145.2 236.879C145.664 237.271 145.896 237.835 145.896 238.571V241.271C145.896 241.471 145.908 241.675 145.932 241.883C145.964 242.083 146.012 242.299 146.076 242.531H144.276ZM142.14 242.651C141.532 242.651 141.048 242.499 140.688 242.195C140.328 241.883 140.148 241.471 140.148 240.959C140.148 240.391 140.36 239.935 140.784 239.591C141.216 239.239 141.816 239.011 142.584 238.907L144.372 238.655V239.699L142.884 239.927C142.564 239.975 142.328 240.063 142.176 240.191C142.024 240.319 141.948 240.495 141.948 240.719C141.948 240.919 142.02 241.071 142.164 241.175C142.308 241.279 142.5 241.331 142.74 241.331C143.116 241.331 143.436 241.231 143.7 241.031C143.964 240.823 144.096 240.583 144.096 240.311L144.264 241.271C144.088 241.727 143.82 242.071 143.46 242.303C143.1 242.535 142.66 242.651 142.14 242.651ZM149.588 242.651C148.692 242.651 147.98 242.471 147.452 242.111C146.924 241.751 146.636 241.255 146.588 240.623H148.196C148.236 240.895 148.372 241.103 148.604 241.247C148.844 241.383 149.172 241.451 149.588 241.451C149.964 241.451 150.236 241.399 150.404 241.295C150.58 241.183 150.668 241.027 150.668 240.827C150.668 240.675 150.616 240.559 150.512 240.479C150.416 240.391 150.236 240.319 149.972 240.263L148.988 240.059C148.26 239.907 147.724 239.679 147.38 239.375C147.036 239.063 146.864 238.663 146.864 238.175C146.864 237.583 147.092 237.123 147.548 236.795C148.004 236.459 148.64 236.291 149.456 236.291C150.264 236.291 150.908 236.455 151.388 236.783C151.868 237.103 152.132 237.551 152.18 238.127H150.572C150.54 237.919 150.428 237.763 150.236 237.659C150.044 237.547 149.772 237.491 149.42 237.491C149.1 237.491 148.86 237.539 148.7 237.635C148.548 237.723 148.472 237.851 148.472 238.019C148.472 238.163 148.536 238.279 148.664 238.367C148.792 238.447 149.004 238.519 149.3 238.583L150.404 238.811C151.02 238.939 151.484 239.179 151.796 239.531C152.116 239.875 152.276 240.283 152.276 240.755C152.276 241.355 152.04 241.823 151.568 242.159C151.104 242.487 150.444 242.651 149.588 242.651ZM153.162 242.531V233.891H154.962V242.531H153.162ZM157.422 242.531V238.739C157.422 238.403 157.334 238.151 157.158 237.983C156.99 237.815 156.742 237.731 156.414 237.731C156.134 237.731 155.882 237.795 155.658 237.923C155.442 238.051 155.27 238.227 155.142 238.451C155.022 238.675 154.962 238.939 154.962 239.243L154.806 237.767C155.006 237.319 155.298 236.963 155.682 236.699C156.074 236.427 156.554 236.291 157.122 236.291C157.802 236.291 158.322 236.483 158.682 236.867C159.042 237.243 159.222 237.751 159.222 238.391V242.531H157.422ZM163.472 242.651C162.792 242.651 162.2 242.519 161.696 242.255C161.192 241.983 160.8 241.607 160.52 241.127C160.248 240.647 160.112 240.095 160.112 239.471C160.112 238.839 160.248 238.287 160.52 237.815C160.8 237.335 161.188 236.963 161.684 236.699C162.18 236.427 162.756 236.291 163.412 236.291C164.044 236.291 164.592 236.419 165.056 236.675C165.52 236.931 165.88 237.287 166.136 237.743C166.392 238.199 166.52 238.735 166.52 239.351C166.52 239.479 166.516 239.599 166.508 239.711C166.5 239.815 166.488 239.915 166.472 240.011H161.168V238.823H165.02L164.708 239.039C164.708 238.543 164.588 238.179 164.348 237.947C164.116 237.707 163.796 237.587 163.388 237.587C162.916 237.587 162.548 237.747 162.284 238.067C162.028 238.387 161.9 238.867 161.9 239.507C161.9 240.131 162.028 240.595 162.284 240.899C162.548 241.203 162.94 241.355 163.46 241.355C163.748 241.355 163.996 241.307 164.204 241.211C164.412 241.115 164.568 240.959 164.672 240.743H166.364C166.164 241.335 165.82 241.803 165.332 242.147C164.852 242.483 164.232 242.651 163.472 242.651ZM170.013 242.651C169.117 242.651 168.405 242.471 167.877 242.111C167.349 241.751 167.061 241.255 167.013 240.623H168.621C168.661 240.895 168.797 241.103 169.029 241.247C169.269 241.383 169.597 241.451 170.013 241.451C170.389 241.451 170.661 241.399 170.829 241.295C171.005 241.183 171.093 241.027 171.093 240.827C171.093 240.675 171.041 240.559 170.937 240.479C170.841 240.391 170.661 240.319 170.397 240.263L169.413 240.059C168.685 239.907 168.149 239.679 167.805 239.375C167.461 239.063 167.289 238.663 167.289 238.175C167.289 237.583 167.517 237.123 167.973 236.795C168.429 236.459 169.065 236.291 169.881 236.291C170.689 236.291 171.333 236.455 171.813 236.783C172.293 237.103 172.557 237.551 172.605 238.127H170.997C170.965 237.919 170.853 237.763 170.661 237.659C170.469 237.547 170.197 237.491 169.845 237.491C169.525 237.491 169.285 237.539 169.125 237.635C168.973 237.723 168.897 237.851 168.897 238.019C168.897 238.163 168.961 238.279 169.089 238.367C169.217 238.447 169.429 238.519 169.725 238.583L170.829 238.811C171.445 238.939 171.909 239.179 172.221 239.531C172.541 239.875 172.701 240.283 172.701 240.755C172.701 241.355 172.465 241.823 171.993 242.159C171.529 242.487 170.869 242.651 170.013 242.651ZM172.817 243.491L175.997 233.291H177.557L174.377 243.491H172.817ZM178.424 244.991L180.116 241.247L180.428 240.731L182.012 236.411H183.932L180.224 244.991H178.424ZM179.72 242.411L177.368 236.411H179.312L181.244 241.883L179.72 242.411ZM187.32 242.651C186.64 242.651 186.048 242.519 185.544 242.255C185.04 241.983 184.648 241.607 184.368 241.127C184.096 240.647 183.96 240.095 183.96 239.471C183.96 238.839 184.096 238.287 184.368 237.815C184.648 237.335 185.036 236.963 185.532 236.699C186.028 236.427 186.604 236.291 187.26 236.291C187.892 236.291 188.44 236.419 188.904 236.675C189.368 236.931 189.728 237.287 189.984 237.743C190.24 238.199 190.368 238.735 190.368 239.351C190.368 239.479 190.364 239.599 190.356 239.711C190.348 239.815 190.336 239.915 190.32 240.011H185.016V238.823H188.868L188.556 239.039C188.556 238.543 188.436 238.179 188.196 237.947C187.964 237.707 187.644 237.587 187.236 237.587C186.764 237.587 186.396 237.747 186.132 238.067C185.876 238.387 185.748 238.867 185.748 239.507C185.748 240.131 185.876 240.595 186.132 240.899C186.396 241.203 186.788 241.355 187.308 241.355C187.596 241.355 187.844 241.307 188.052 241.211C188.26 241.115 188.416 240.959 188.52 240.743H190.212C190.012 241.335 189.668 241.803 189.18 242.147C188.7 242.483 188.08 242.651 187.32 242.651ZM195.053 242.531C195.005 242.355 194.969 242.167 194.945 241.967C194.929 241.767 194.921 241.535 194.921 241.271H194.873V238.379C194.873 238.131 194.789 237.939 194.621 237.803C194.461 237.659 194.221 237.587 193.901 237.587C193.597 237.587 193.353 237.639 193.169 237.743C192.993 237.847 192.877 237.999 192.821 238.199H191.105C191.185 237.647 191.469 237.191 191.957 236.831C192.445 236.471 193.113 236.291 193.961 236.291C194.841 236.291 195.513 236.487 195.977 236.879C196.441 237.271 196.673 237.835 196.673 238.571V241.271C196.673 241.471 196.685 241.675 196.709 241.883C196.741 242.083 196.789 242.299 196.853 242.531H195.053ZM192.917 242.651C192.309 242.651 191.825 242.499 191.465 242.195C191.105 241.883 190.925 241.471 190.925 240.959C190.925 240.391 191.137 239.935 191.561 239.591C191.993 239.239 192.593 239.011 193.361 238.907L195.149 238.655V239.699L193.661 239.927C193.341 239.975 193.105 240.063 192.953 240.191C192.801 240.319 192.725 240.495 192.725 240.719C192.725 240.919 192.797 241.071 192.941 241.175C193.085 241.279 193.277 241.331 193.517 241.331C193.893 241.331 194.213 241.231 194.477 241.031C194.741 240.823 194.873 240.583 194.873 240.311L195.041 241.271C194.865 241.727 194.597 242.071 194.237 242.303C193.877 242.535 193.437 242.651 192.917 242.651ZM198.057 242.531V236.411H199.821V237.851H199.857V242.531H198.057ZM199.857 239.339L199.701 237.887C199.845 237.367 200.081 236.971 200.409 236.699C200.737 236.427 201.145 236.291 201.633 236.291C201.785 236.291 201.897 236.307 201.969 236.339V238.019C201.929 238.003 201.873 237.995 201.801 237.995C201.729 237.987 201.641 237.983 201.537 237.983C200.961 237.983 200.537 238.087 200.265 238.295C199.993 238.495 199.857 238.843 199.857 239.339ZM115.075 257.639C113.955 257.639 113.059 257.391 112.387 256.895C111.715 256.391 111.323 255.683 111.211 254.771H112.987C113.043 255.235 113.267 255.603 113.659 255.875C114.051 256.139 114.551 256.271 115.159 256.271C115.655 256.271 116.035 256.183 116.299 256.007C116.571 255.831 116.707 255.595 116.707 255.299C116.707 255.019 116.627 254.795 116.467 254.627C116.307 254.451 116.031 254.311 115.639 254.207L114.031 253.763C113.207 253.531 112.603 253.215 112.219 252.815C111.843 252.407 111.655 251.899 111.655 251.291C111.655 250.771 111.787 250.323 112.051 249.947C112.323 249.563 112.703 249.271 113.191 249.071C113.679 248.863 114.251 248.759 114.907 248.759C115.915 248.759 116.719 248.999 117.319 249.479C117.919 249.951 118.259 250.579 118.339 251.363H116.563C116.483 250.939 116.287 250.627 115.975 250.427C115.671 250.227 115.279 250.127 114.799 250.127C114.383 250.127 114.051 250.207 113.803 250.367C113.555 250.527 113.431 250.743 113.431 251.015C113.431 251.223 113.499 251.415 113.635 251.591C113.771 251.759 114.055 251.903 114.487 252.023L116.095 252.467C116.943 252.699 117.551 253.019 117.919 253.427C118.295 253.827 118.483 254.335 118.483 254.951C118.483 255.815 118.183 256.479 117.583 256.943C116.983 257.407 116.147 257.639 115.075 257.639ZM123.203 257.651C122.619 257.651 122.151 257.515 121.799 257.243C121.447 256.971 121.239 256.599 121.175 256.127L121.271 256.115V259.991H119.471V251.411H121.235V252.767L121.127 252.743C121.215 252.295 121.455 251.943 121.847 251.687C122.239 251.423 122.723 251.291 123.299 251.291C123.851 251.291 124.327 251.423 124.727 251.687C125.135 251.943 125.447 252.307 125.663 252.779C125.887 253.251 125.999 253.807 125.999 254.447C125.999 255.095 125.883 255.659 125.651 256.139C125.419 256.619 125.095 256.991 124.679 257.255C124.263 257.519 123.771 257.651 123.203 257.651ZM122.699 256.211C123.123 256.211 123.467 256.059 123.731 255.755C123.995 255.451 124.127 255.019 124.127 254.459C124.127 253.899 123.991 253.471 123.719 253.175C123.455 252.879 123.107 252.731 122.675 252.731C122.259 252.731 121.915 252.883 121.643 253.187C121.379 253.483 121.247 253.911 121.247 254.471C121.247 255.031 121.379 255.463 121.643 255.767C121.915 256.063 122.267 256.211 122.699 256.211ZM130.003 257.651C129.323 257.651 128.731 257.519 128.227 257.255C127.723 256.983 127.331 256.607 127.051 256.127C126.779 255.647 126.643 255.095 126.643 254.471C126.643 253.839 126.779 253.287 127.051 252.815C127.331 252.335 127.719 251.963 128.215 251.699C128.711 251.427 129.287 251.291 129.943 251.291C130.575 251.291 131.123 251.419 131.587 251.675C132.051 251.931 132.411 252.287 132.667 252.743C132.923 253.199 133.051 253.735 133.051 254.351C133.051 254.479 133.047 254.599 133.039 254.711C133.031 254.815 133.019 254.915 133.003 255.011H127.699V253.823H131.551L131.239 254.039C131.239 253.543 131.119 253.179 130.879 252.947C130.647 252.707 130.327 252.587 129.919 252.587C129.447 252.587 129.079 252.747 128.815 253.067C128.559 253.387 128.431 253.867 128.431 254.507C128.431 255.131 128.559 255.595 128.815 255.899C129.079 256.203 129.471 256.355 129.991 256.355C130.279 256.355 130.527 256.307 130.735 256.211C130.943 256.115 131.099 255.959 131.203 255.743H132.895C132.695 256.335 132.351 256.803 131.863 257.147C131.383 257.483 130.763 257.651 130.003 257.651ZM137.011 257.651C136.331 257.651 135.739 257.519 135.235 257.255C134.731 256.983 134.339 256.607 134.059 256.127C133.787 255.647 133.651 255.095 133.651 254.471C133.651 253.839 133.787 253.287 134.059 252.815C134.339 252.335 134.727 251.963 135.223 251.699C135.719 251.427 136.295 251.291 136.951 251.291C137.583 251.291 138.131 251.419 138.595 251.675C139.059 251.931 139.419 252.287 139.675 252.743C139.931 253.199 140.059 253.735 140.059 254.351C140.059 254.479 140.055 254.599 140.047 254.711C140.039 254.815 140.027 254.915 140.011 255.011H134.707V253.823H138.559L138.247 254.039C138.247 253.543 138.127 253.179 137.887 252.947C137.655 252.707 137.335 252.587 136.927 252.587C136.455 252.587 136.087 252.747 135.823 253.067C135.567 253.387 135.439 253.867 135.439 254.507C135.439 255.131 135.567 255.595 135.823 255.899C136.087 256.203 136.479 256.355 136.999 256.355C137.287 256.355 137.535 256.307 137.743 256.211C137.951 256.115 138.107 255.959 138.211 255.743H139.903C139.703 256.335 139.359 256.803 138.871 257.147C138.391 257.483 137.771 257.651 137.011 257.651ZM145.448 257.531V256.175L145.568 256.199C145.488 256.639 145.248 256.991 144.848 257.255C144.456 257.519 143.984 257.651 143.432 257.651C142.872 257.651 142.384 257.523 141.968 257.267C141.56 257.003 141.244 256.635 141.02 256.163C140.796 255.691 140.684 255.135 140.684 254.495C140.684 253.847 140.8 253.283 141.032 252.803C141.264 252.323 141.588 251.951 142.004 251.687C142.428 251.423 142.92 251.291 143.48 251.291C144.064 251.291 144.536 251.427 144.896 251.699C145.264 251.971 145.48 252.343 145.544 252.815L145.412 252.827V248.891H147.212V257.531H145.448ZM144.008 256.211C144.432 256.211 144.776 256.063 145.04 255.767C145.304 255.463 145.436 255.031 145.436 254.471C145.436 253.911 145.3 253.483 145.028 253.187C144.764 252.883 144.416 252.731 143.984 252.731C143.568 252.731 143.224 252.883 142.952 253.187C142.688 253.491 142.556 253.923 142.556 254.483C142.556 255.043 142.688 255.471 142.952 255.767C143.224 256.063 143.576 256.211 144.008 256.211ZM150.936 257.531V248.891H152.736V257.531H150.936ZM154.17 257.531V251.411H155.97V257.531H154.17ZM154.11 250.595V248.651H156.03V250.595H154.11ZM157.405 257.531V251.411H159.169V252.851H159.205V257.531H157.405ZM161.521 257.531V253.643C161.521 253.331 161.437 253.103 161.269 252.959C161.109 252.807 160.881 252.731 160.585 252.731C160.329 252.731 160.093 252.791 159.877 252.911C159.669 253.023 159.505 253.187 159.385 253.403C159.265 253.611 159.205 253.859 159.205 254.147L159.049 252.767C159.249 252.319 159.537 251.963 159.913 251.699C160.297 251.427 160.757 251.291 161.293 251.291C161.933 251.291 162.429 251.471 162.781 251.831C163.141 252.191 163.321 252.643 163.321 253.187V257.531H161.521ZM165.637 257.531V253.643C165.637 253.331 165.553 253.103 165.385 252.959C165.225 252.807 164.997 252.731 164.701 252.731C164.445 252.731 164.209 252.791 163.993 252.911C163.785 253.023 163.621 253.187 163.501 253.403C163.381 253.611 163.321 253.859 163.321 254.147L163.045 252.767C163.245 252.319 163.541 251.963 163.933 251.699C164.333 251.427 164.813 251.291 165.373 251.291C166.037 251.291 166.545 251.479 166.897 251.855C167.257 252.223 167.437 252.707 167.437 253.307V257.531H165.637ZM168.737 257.531V251.411H170.537V257.531H168.737ZM168.677 250.595V248.651H170.597V250.595H168.677ZM174.781 257.663C173.997 257.663 173.413 257.475 173.029 257.099C172.653 256.715 172.465 256.135 172.465 255.359V250.043L174.265 249.371V255.419C174.265 255.691 174.341 255.895 174.493 256.031C174.645 256.167 174.881 256.235 175.201 256.235C175.321 256.235 175.433 256.223 175.537 256.199C175.641 256.175 175.745 256.147 175.849 256.115V257.483C175.745 257.539 175.597 257.583 175.405 257.615C175.221 257.647 175.013 257.663 174.781 257.663ZM171.325 252.779V251.411H175.849V252.779H171.325ZM182.021 257.651C181.133 257.651 180.405 257.423 179.837 256.967C179.269 256.511 178.917 255.871 178.781 255.047H180.617C180.681 255.415 180.841 255.707 181.097 255.923C181.353 256.131 181.645 256.235 181.973 256.235C182.349 256.235 182.649 256.107 182.873 255.851C183.105 255.587 183.221 255.191 183.221 254.663C183.221 254.159 183.113 253.775 182.897 253.511C182.681 253.239 182.385 253.103 182.009 253.103C181.793 253.103 181.589 253.155 181.397 253.259C181.205 253.355 181.045 253.515 180.917 253.739H179.237L179.681 248.891H184.649V250.307H180.329L181.313 250.175L181.097 252.875L180.497 252.791C180.705 252.463 180.957 252.215 181.253 252.047C181.557 251.871 181.941 251.783 182.405 251.783C182.957 251.783 183.441 251.903 183.857 252.143C184.273 252.383 184.597 252.719 184.829 253.151C185.061 253.583 185.177 254.095 185.177 254.687C185.177 255.311 185.045 255.843 184.781 256.283C184.517 256.723 184.149 257.063 183.677 257.303C183.205 257.535 182.653 257.651 182.021 257.651ZM189.605 257.651C188.885 257.651 188.241 257.463 187.673 257.087C187.113 256.703 186.673 256.175 186.353 255.503C186.033 254.823 185.873 254.047 185.873 253.175C185.873 252.303 186.033 251.539 186.353 250.883C186.673 250.219 187.113 249.703 187.673 249.335C188.241 248.959 188.885 248.771 189.605 248.771C190.333 248.771 190.977 248.959 191.537 249.335C192.097 249.703 192.537 250.219 192.857 250.883C193.177 251.539 193.337 252.303 193.337 253.175C193.337 254.055 193.177 254.831 192.857 255.503C192.537 256.175 192.093 256.703 191.525 257.087C190.965 257.463 190.325 257.651 189.605 257.651ZM189.605 256.115C190.013 256.115 190.349 255.979 190.613 255.707C190.877 255.435 191.073 255.075 191.201 254.627C191.329 254.179 191.393 253.691 191.393 253.163C191.393 252.635 191.329 252.155 191.201 251.723C191.073 251.291 190.877 250.947 190.613 250.691C190.349 250.435 190.013 250.307 189.605 250.307C189.197 250.307 188.861 250.439 188.597 250.703C188.333 250.959 188.137 251.303 188.009 251.735C187.881 252.167 187.817 252.643 187.817 253.163C187.817 253.699 187.881 254.191 188.009 254.639C188.137 255.087 188.333 255.447 188.597 255.719C188.869 255.983 189.205 256.115 189.605 256.115ZM194.412 257.531V251.411H196.176V252.851H196.212V257.531H194.412ZM198.528 257.531V253.643C198.528 253.331 198.444 253.103 198.276 252.959C198.116 252.807 197.888 252.731 197.592 252.731C197.336 252.731 197.1 252.791 196.884 252.911C196.676 253.023 196.512 253.187 196.392 253.403C196.272 253.611 196.212 253.859 196.212 254.147L196.056 252.767C196.256 252.319 196.544 251.963 196.92 251.699C197.304 251.427 197.764 251.291 198.3 251.291C198.94 251.291 199.436 251.471 199.788 251.831C200.148 252.191 200.328 252.643 200.328 253.187V257.531H198.528ZM202.644 257.531V253.643C202.644 253.331 202.56 253.103 202.392 252.959C202.232 252.807 202.004 252.731 201.708 252.731C201.452 252.731 201.216 252.791 201 252.911C200.792 253.023 200.628 253.187 200.508 253.403C200.388 253.611 200.328 253.859 200.328 254.147L200.052 252.767C200.252 252.319 200.548 251.963 200.94 251.699C201.34 251.427 201.82 251.291 202.38 251.291C203.044 251.291 203.552 251.479 203.904 251.855C204.264 252.223 204.444 252.707 204.444 253.307V257.531H202.644ZM209.547 257.651C208.963 257.651 208.495 257.515 208.143 257.243C207.791 256.971 207.583 256.599 207.519 256.127L207.615 256.115V259.991H205.815V251.411H207.579V252.767L207.471 252.743C207.559 252.295 207.799 251.943 208.191 251.687C208.583 251.423 209.067 251.291 209.643 251.291C210.195 251.291 210.671 251.423 211.071 251.687C211.479 251.943 211.791 252.307 212.007 252.779C212.231 253.251 212.343 253.807 212.343 254.447C212.343 255.095 212.227 255.659 211.995 256.139C211.763 256.619 211.439 256.991 211.023 257.255C210.607 257.519 210.115 257.651 209.547 257.651ZM209.043 256.211C209.467 256.211 209.811 256.059 210.075 255.755C210.339 255.451 210.471 255.019 210.471 254.459C210.471 253.899 210.335 253.471 210.063 253.175C209.799 252.879 209.451 252.731 209.019 252.731C208.603 252.731 208.259 252.883 207.987 253.187C207.723 253.483 207.591 253.911 207.591 254.471C207.591 255.031 207.723 255.463 207.987 255.767C208.259 256.063 208.611 256.211 209.043 256.211ZM213.35 257.531V248.891H215.15V257.531H213.35ZM217.61 257.531V253.739C217.61 253.403 217.522 253.151 217.346 252.983C217.178 252.815 216.93 252.731 216.602 252.731C216.322 252.731 216.07 252.795 215.846 252.923C215.63 253.051 215.458 253.227 215.33 253.451C215.21 253.675 215.15 253.939 215.15 254.243L214.994 252.767C215.194 252.319 215.486 251.963 215.87 251.699C216.262 251.427 216.742 251.291 217.31 251.291C217.99 251.291 218.51 251.483 218.87 251.867C219.23 252.243 219.41 252.751 219.41 253.391V257.531H217.61Z" fill="#F9F9F9"/>
                                </g>
                            </svg>
                            {{-- Turn --}}
                            {{-- The turn off the back road onto the highway. --}}
                            <svg id="route-arrow" overflow="visible" x="510" y="491" width="36" height="87" viewBox="0 0 36 87" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 81.0001C21.5 68.0001 30.8216 56.4124 29.5 46.5001C28.5 39.0001 22 28.0001 20 24.0001" stroke-width="12" stroke-linecap="round" stroke="#E07020" pathLength="1" class="hero-route__line"/>
                                <path d="M10.5294 5.08128L29.8598 18.2374L8.80109 28.4L10.5294 5.08128Z" fill="#E07020" class="hero-route__head"/>
                            </svg>
                        </svg>
                    </figure>

                    {{-- Says plainly that there is more below, for a visitor
                         who landed on a screen the splash fills exactly. --}}
                    <a
                        href="#why"
                        class="mt-2 inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white"
                    >
                        {{ __('Details below') }}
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

            <section class="border-t border-zinc-200 dark:border-zinc-700" data-test="cta">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 px-6 py-20 ">
            <div class="flex flex-col gap-1">
            <flux:heading class="text-center pb-10" size="xl" level="2">{{ __('Where this project is going') }}</flux:heading>

                {{-- role="list" because Tailwind's reset strips the list styling,
                    and a list without it is not announced as one by VoiceOver. --}}
                <ol
                    role="list"
                    class="relative flex flex-col gap-8 border-s border-neutral-200 ps-8 dark:border-neutral-700"
                >
                    @foreach ($roadmap as $step)
                        @php $style = $statusStyles[$step['status']] ?? $statusStyles['next']; @endphp

                        <li class="relative" data-test="roadmap-step">
                            {{-- Sits on the line rather than beside it, so the eye
                                reads one thread rather than two columns. --}}
                            <span
                                class="absolute -start-8 top-1 flex size-5 -translate-x-1/2 items-center justify-center rounded-full {{ $style['dot'] }}"
                                aria-hidden="true"
                            >
                                @if ($step['status'] === 'done')
                                    <flux:icon.check class="size-3" />
                                @endif
                            </span>

                            <div class="flex flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <flux:heading level="3">{{ $step['title'] }}</flux:heading>

                                    @if (filled($step['when'] ?? null))
                                        <flux:badge :color="$style['badge']" size="sm">{{ $step['when'] }}</flux:badge>
                                    @endif
                                </div>

                                <flux:text class="max-w-2xl">{{ $step['body'] }}</flux:text>
                            </div>
                        </li>
                    @endforeach
                </ol>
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
            <flux:toast.group position="top center" class="pt-20">
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
