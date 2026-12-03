<?php

use App\Actions\RoadFlags\FlagAsSelection;
use App\Actions\RoadFlags\FlaggedRoadDetails;
use App\Actions\RoadFlags\FlaggedRoadsInView;
use App\Actions\RoadFlags\FlagGeometry;
use App\Actions\RoadFlags\RoadSegmentsInView;
use App\Actions\RoadFlags\RoadSelection;
use App\Actions\RoadFlags\SelectRoad;
use App\Actions\RoadFlags\StoreRoadFlag;
use App\Actions\RoadFlags\UpdateRoadFlag;
use App\Models\RoadFlag;
use App\Models\SegmentReport;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Flag a road')] class extends Component {
    /**
     * How many roads one rider may flag per minute.
     */
    public const FLAGS_PER_MINUTE = 5;

    /**
     * Enough text for an admin to judge the report by.
     */
    public const MIN_NOTES = 15;

    public const MAX_NOTES = 2000;

    /**
     * The shortest stretch of a road worth flagging, as a fraction of it.
     * Anything less is a slip of the hand rather than a stretch of road.
     */
    public const MIN_TRIM = 0.01;

    /**
     * The ways the selected road covers, whether or not it is trimmed.
     *
     * @var list<int>
     */
    public array $selectedSegmentIds = [];

    /**
     * How far along the road each end sits. A freshly clicked road runs
     * from one end to the other until an end is dragged in.
     */
    public float $trimStart = 0.0;

    public float $trimEnd = 1.0;

    /**
     * What the rider is told they have picked, kept across requests so the
     * geometry itself never has to make the round trip.
     *
     * @var array{label: string, length_m: int}|null
     */
    public ?array $selectionSummary = null;

    /**
     * The flag this one answers, if the rider got here by being asked for a
     * corrected version of an earlier one.
     */
    public ?int $revisingFlagId = null;

    /**
     * Everything the rider says is wrong with the road.
     *
     * @var list<string>
     */
    public array $reasons = [];

    public int $severity = 3;

    public string $notes = '';

    /**
     * Whether the map is drawing the flags that already cover these roads.
     *
     * Off to begin with: a rider arrives here to report a road, and an
     * overlay drawn over the danger colours before they have asked for it
     * is one more thing to read past.
     */
    public bool $showFlagged = false;

    /**
     * Whether the pop-out is open, held here rather than in the browser so
     * that a re-render of the page cannot leave it disagreeing with itself.
     */
    public bool $showingFlaggedDetails = false;

    /**
     * What the pop-out says about the flag it was opened on.
     *
     * Locked because it is read back out of the database on every open, so
     * nothing the browser sent about it is worth keeping.
     *
     * @var array<string, mixed>|null
     */
    #[Locked]
    public ?array $flaggedDetails = null;

    /**
     * Take the ends where the rider dropped them.
     */
    public function setTrim(float $start, float $end): void
    {
        if ($this->selectedSegmentIds === []) {
            return;
        }

        $from = max(0.0, min(1.0, min($start, $end)));
        $to = max(0.0, min(1.0, max($start, $end)));

        if ($to - $from < self::MIN_TRIM) {
            Flux::toast(variant: 'warning', text: __('That is too short a stretch to flag. Drag the ends further apart.'));

            // The map moved its handles before asking; put them back where
            // the selection actually still is.
            $this->applySelection($this->currentSelection(), fit: false);

            return;
        }

        $this->trimStart = $from;
        $this->trimEnd = $to;

        $this->applySelection($this->currentSelection(), fit: false);
    }

    /**
     * The roads under the map's current view.
     *
     * `capped` says the view holds more roads than were sent, which is
     * what stops the map reusing a partial answer as it moves.
     *
     * @return array{roads: list<array{id: int, label: string, danger: int, coordinates: list<array{float, float}>}>, zoomed_out: bool, capped: bool}
     */
    #[Renderless]
    public function roadsInView(
        float $south,
        float $west,
        float $north,
        float $east,
        int $zoom,
        RoadSegmentsInView $roadsInView,
    ): array {
        if ($zoom < RoadSegmentsInView::MIN_ZOOM) {
            return ['roads' => [], 'zoomed_out' => true, 'capped' => false];
        }

        $roads = $roadsInView->handle($south, $west, $north, $east);

        return [
            'roads' => $roads,
            'zoomed_out' => false,
            'capped' => count($roads) >= RoadSegmentsInView::MAX_SEGMENTS,
        ];
    }

    /**
     * The flags already covering roads under the map's current view.
     *
     * @return array{flags: list<array{id: int, label: string, status: string, own: bool, parts: list<array{coordinates: list<array{float, float}>}>}>, capped: bool}
     */
    #[Renderless]
    public function flaggedRoadsInView(
        float $south,
        float $west,
        float $north,
        float $east,
        int $zoom,
        FlaggedRoadsInView $flaggedRoadsInView,
    ): array {
        // The toggle has been through the browser since it was set, so the
        // answer is the one the server holds: an overlay that is off sends
        // nothing back, whatever the map asks for.
        if (! $this->showFlagged || $zoom < RoadSegmentsInView::MIN_ZOOM) {
            return ['flags' => [], 'capped' => false];
        }

        return $flaggedRoadsInView->handle(Auth::user(), $south, $west, $north, $east);
    }

    /**
     * Show or hide the flags that already cover these roads.
     *
     * The map lives behind `wire:ignore`, so it is told in an event rather
     * than by being re-rendered: rebuilding it would throw away the view
     * the rider had panned and zoomed to.
     */
    public function toggleFlaggedRoads(): void
    {
        $this->showFlagged = ! $this->showFlagged;

        // Nothing is drawn to still be asking about.
        if (! $this->showFlagged) {
            $this->closeFlaggedDetails();
        }

        $this->dispatch('flagged-overlay', visible: $this->showFlagged);
    }

    /**
     * Open the pop-out on one of the flags drawn on the overlay.
     */
    public function showFlaggedDetails(RoadFlag $flag, FlaggedRoadDetails $flaggedRoadDetails): void
    {
        $this->authorize('viewOnMap', $flag);

        $this->flaggedDetails = $flaggedRoadDetails->handle($flag, own: $flag->user_id === Auth::id());
        $this->showingFlaggedDetails = true;
    }

    /**
     * Put the pop-out away and forget what was in it.
     */
    public function closeFlaggedDetails(): void
    {
        $this->reset('showingFlaggedDetails', 'flaggedDetails');
    }

    /**
     * A click on the map takes the whole road it landed on. Trimming comes
     * after, by dragging the ends in.
     */
    public function selectRoad(int $roadSegmentId, SelectRoad $selectRoad): void
    {
        $selection = $selectRoad->handle($roadSegmentId);

        $this->selectedSegmentIds = $selection->roadSegmentIds();

        // A road comes back whole, however the last one was trimmed, so
        // clicking it again is how a rider starts over.
        $this->trimStart = 0.0;
        $this->trimEnd = 1.0;

        $this->applySelection($selection);
    }

    /**
     * Take one reason back out of the bank.
     */
    public function removeReason(string $reason): void
    {
        $this->reasons = array_values(array_filter(
            $this->reasons,
            fn (string $chosen): bool => $chosen !== $reason,
        ));
    }

    /**
     * Drop whatever is picked and tell the map to stop drawing it.
     */
    public function clearSelection(): void
    {
        $this->reset('selectedSegmentIds', 'trimStart', 'trimEnd', 'selectionSummary', 'revisingFlagId');

        $this->dispatch('flag-selection', selection: null, trim: null, fit: false);
    }

    /**
     * Submit what is picked as a flag for review.
     */
    public function submit(StoreRoadFlag $storeRoadFlag, UpdateRoadFlag $updateRoadFlag): void
    {
        $this->validate();

        $selection = $this->currentSelection();

        if ($selection->isEmpty()) {
            $this->addError('selection', __('Pick a road on the map first.'));

            return;
        }

        $key = 'flag-road:'.Auth::id();

        if (RateLimiter::tooManyAttempts($key, self::FLAGS_PER_MINUTE)) {
            $this->addError('selection', __('That is a lot of flagging. Try again in :seconds seconds.', [
                'seconds' => RateLimiter::availableIn($key),
            ]));

            return;
        }

        RateLimiter::increment($key);

        $correcting = $this->flagBeingCorrected();

        if ($correcting !== null) {
            $updateRoadFlag->handle(
                $correcting,
                $selection,
                array_values($this->reasons),
                $this->severity,
                $this->notes,
            );
        } else {
            $storeRoadFlag->handle(
                Auth::user(),
                $selection,
                array_values($this->reasons),
                $this->severity,
                $this->notes,
            );
        }

        $this->reset('reasons', 'notes', 'severity');
        $this->clearSelection();

        unset($this->flags);

        Flux::toast(variant: 'success', text: $correcting !== null
            ? __('Thanks — your flag has gone back for another look.')
            : __('Thanks — a maintainer will take a look at that road.'));
    }

    /**
     * Draw one of the rider's own flags on the map.
     */
    public function showFlag(RoadFlag $flag, FlagGeometry $flagGeometry): void
    {
        $this->authorize('view', $flag);

        $this->dispatch('flag-selection', selection: $flagGeometry->handle($flag), trim: null, fit: true);
    }

    /**
     * Read a rejected flag back into the form so the rider can report the
     * road again with whatever the maintainer asked for put right.
     *
     * The rejected flag is left exactly as it is: submitting sends a fresh
     * one, so what was decided before, and the comment explaining it, stay
     * on the record.
     */
    public function revise(RoadFlag $flag, FlagAsSelection $flagAsSelection): void
    {
        $this->authorize('revise', $flag);

        $selection = $flagAsSelection->handle($flag);

        if ($selection === null) {
            Flux::toast(variant: 'warning', text: __('That road is no longer on the map. Pick it out again above.'));

            return;
        }

        $this->reasons = array_values($flag->reasons ?? []);
        $this->severity = $flag->severity;
        $this->notes = $flag->notes;

        $this->selectedSegmentIds = $selection['road_segment_ids'];
        $this->trimStart = $selection['trim_start'];
        $this->trimEnd = $selection['trim_end'];
        $this->revisingFlagId = $flag->id;

        $this->resetValidation();
        $this->applySelection($this->currentSelection());

        // The form sits above the list the button was clicked in, so the
        // rider is looking at the wrong part of the page by the time it is
        // filled in.
        $this->dispatch('flag-form-focus');

        Flux::toast(text: __('Make suggested changes and resubmit.'));
    }

    /**
     * Withdraw a flag nobody has acted on yet.
     */
    public function withdraw(RoadFlag $flag): void
    {
        $this->authorize('delete', $flag);

        $flag->delete();

        unset($this->flags);

        Flux::toast(variant: 'success', text: __('Flag withdrawn.'));
    }

    /**
     * The rider's own flags, newest first.
     *
     * @return Collection<int, RoadFlag>
     */
    #[Computed(persist: false)]
    public function flags(): Collection
    {
        return RoadFlag::query()
            ->where('user_id', Auth::id())
            ->withCount('segments')
            ->latest('id')
            ->limit(10)
            ->get();
    }

    /**
     * Where to open the map: the start of the rider's most recent route if
     * they have uploaded one, since that is the area they ride.
     *
     * @return array{float, float}
     */
    #[Computed(persist: false)]
    public function mapCentre(): array
    {
        $row = DB::selectOne(
            'select ST_Y(ST_StartPoint(geom)) as lat, ST_X(ST_StartPoint(geom)) as lon
             from routes where user_id = ? order by id desc limit 1',
            [Auth::id()],
        );

        $values = (array) $row;

        return isset($values['lat'], $values['lon'])
            ? [(float) $values['lat'], (float) $values['lon']]
            : [44.26, -72.58];
    }

    /**
     * Whether the rider has picked something they could submit.
     */
    #[Computed(persist: false)]
    public function hasSelection(): bool
    {
        return $this->selectionSummary !== null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'reasons' => ['required', 'array', 'min:1'],
            'reasons.*' => ['string', 'in:'.implode(',', RoadFlag::REASONS)],
            'severity' => ['required', 'integer', 'between:'.SegmentReport::MIN_SEVERITY.','.SegmentReport::MAX_SEVERITY],
            'notes' => ['required', 'string', 'min:'.self::MIN_NOTES, 'max:'.self::MAX_NOTES],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'notes' => __('description'),
            'reasons' => __('what is wrong with it'),
        ];
    }

    /**
     * The flag this submission corrects, if it corrects one.
     *
     * The id has been through the browser since it was set, so it is worth
     * no more than any other input: if it names a flag that is not the
     * rider's own, or one nobody asked them to correct, what they sent is
     * taken as a new flag instead.
     */
    private function flagBeingCorrected(): ?RoadFlag
    {
        if ($this->revisingFlagId === null) {
            return null;
        }

        $flag = RoadFlag::query()->find($this->revisingFlagId);

        return $flag !== null && Auth::user()->can('revise', $flag) ? $flag : null;
    }

    /**
     * What is picked right now, rebuilt from the ways and the two ends held
     * in the component rather than carried around as geometry.
     */
    private function currentSelection(): RoadSelection
    {
        if ($this->selectedSegmentIds === []) {
            return new RoadSelection;
        }

        $selectRoad = app(SelectRoad::class);

        return $this->isTrimmed()
            ? $selectRoad->trim($this->selectedSegmentIds, $this->trimStart, $this->trimEnd)
            : $selectRoad->forSegments($this->selectedSegmentIds);
    }

    /**
     * Whether the rider has actually pulled an end in, as opposed to
     * opening the handles and leaving them where they were.
     */
    private function isTrimmed(): bool
    {
        return $this->trimStart > 0.0 || $this->trimEnd < 1.0;
    }

    /**
     * Hand a fresh selection to both the form and the map.
     *
     * The map only refits itself around a newly clicked road: refitting
     * while someone drags an end in would pull the map out from under them.
     */
    private function applySelection(RoadSelection $selection, bool $fit = true): void
    {
        if ($selection->isEmpty()) {
            $this->clearSelection();

            return;
        }

        $this->selectionSummary = [
            'label' => $selection->label(),
            'length_m' => $selection->lengthMetres(),
        ];

        $this->resetErrorBag('selection');

        $this->dispatch(
            'flag-selection',
            selection: $selection->forMap(),
            trim: [$this->trimStart, $this->trimEnd],
            fit: $fit,
        );
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Flag a dangerous road') }}</flux:heading>
        <flux:text class="mt-1">
            {{ __('Select a road or road segment you think others should be aware of. A maintainer reads every one before it changes anybody\'s route.') }}
        </flux:text>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:text class="text-sm" data-test="map-hint">
            @if ($this->hasSelection)
                {{ __('Drag either end of the road in to pick out part of it, or click another road.') }}
            @else
                {{ __('Zoom in to select a road. Click a road to select all of it.') }}
            @endif

            @if ($showFlagged)
                {{ __('Click a marked road to read what was reported about it.') }}
            @endif
        </flux:text>

        <flux:button
            size="sm"
            :variant="$showFlagged ? 'primary' : 'subtle'"
            icon="flag"
            wire:click="toggleFlaggedRoads"
            :aria-pressed="$showFlagged ? 'true' : 'false'"
            data-test="toggle-flagged"
        >
            {{ $showFlagged ? __('Hide flagged roads') : __('Show flagged roads') }}
        </flux:button>
    </div>

    <div
        wire:ignore
        x-data="segmentFlagger(@js($this->mapCentre), @js(\App\Actions\RoadFlags\RoadSegmentsInView::MIN_ZOOM), @js($showFlagged))"
        x-on:flag-form-focus.window="$el.scrollIntoView({ behavior: 'smooth', block: 'start' })"
        class="h-[22rem] w-full overflow-hidden rounded-xl border border-neutral-200 sm:h-[34rem] dark:border-neutral-700"
        data-test="flag-map"
    ></div>

    @if ($showFlagged)
        {{--
            What the lines on the overlay mean. The hex is the twin of
            FLAGGED_COLOR in resources/js/danger.js, which draws them, so a
            change to one is a change to both. The dash is repeated here
            rather than described, because solid against broken is the only
            thing telling the two apart on the map.
        --}}
        <div class="flex flex-wrap items-center gap-x-6 gap-y-2" data-test="flagged-key">
            <span class="flex items-center gap-2">
                <svg width="28" height="10" viewBox="0 0 28 10" aria-hidden="true" class="shrink-0">
                    <line x1="2" y1="5" x2="26" y2="5" stroke="#4b9cf9" stroke-width="5" stroke-linecap="round" />
                </svg>

                <flux:text class="text-sm">{{ __('Accepted') }}</flux:text>
            </span>

            <span class="flex items-center gap-2">
                <svg width="28" height="10" viewBox="0 0 28 10" aria-hidden="true" class="shrink-0">
                    <line x1="2" y1="5" x2="26" y2="5" stroke="#898781" stroke-width="5" stroke-linecap="round" />
                </svg>

                <flux:text class="text-sm">{{ __('Yours, under review') }}</flux:text>
            </span>
        </div>
    @endif

    @error('selection')
        <flux:callout variant="danger" icon="exclamation-triangle">{{ $message }}</flux:callout>
    @enderror

    <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
        @if ($this->hasSelection)
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3" data-test="selection-summary">
                <div class="flex flex-wrap items-center gap-2">
                    <flux:badge variant="warning" size="sm">
                        {{ $trimStart > 0 || $trimEnd < 1 ? __('Part of road') : __('Whole road') }}
                    </flux:badge>
                    <flux:heading size="sm">{{ $selectionSummary['label'] }}</flux:heading>
                    <flux:text class="text-sm tabular-nums">
                        {{ number_format($selectionSummary['length_m'] / 1000, 1) }} km
                    </flux:text>
                </div>

                <flux:button size="sm" variant="subtle" icon="x-mark" wire:click="clearSelection" data-test="clear-selection">
                    {{ __('Clear') }}
                </flux:button>
            </div>
        @else
            <flux:text class="mb-4 block text-sm" data-test="nothing-selected">
                {{ __('Nothing selected yet. Pick a road on the map above.') }}
            </flux:text>
        @endif

        <form wire:submit="submit" class="grid gap-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:field>
                    <flux:label>{{ __('What is wrong with it') }}</flux:label>

                    <div
                        class="flex min-h-10 flex-wrap items-center gap-2 rounded-lg border border-neutral-200 p-2 dark:border-neutral-700"
                        data-test="reason-bank"
                    >
                        @foreach ($reasons as $chosen)
                            <flux:badge size="sm" variant="pill" color="amber" wire:key="reason-{{ $loop->index }}">
                                {{ __($chosen) }}

                                <flux:badge.close
                                    wire:click="removeReason('{{ $chosen }}')"
                                    :data-test="'remove-reason-'.$loop->index"
                                />
                            </flux:badge>
                        @endforeach


                        <flux:dropdown position="bottom start">
                            <flux:button size="xs" variant="subtle" icon="plus" data-test="reasons-dropdown">
                                {{ __('Add') }}
                            </flux:button>

                            <flux:menu>
                                {{-- Live, so the bank fills in as the boxes are ticked. --}}
                                <flux:menu.checkbox.group wire:model.live="reasons">
                                    @foreach (\App\Models\RoadFlag::REASONS as $reasonOption)
                                        <flux:menu.checkbox :value="$reasonOption">
                                            {{ __($reasonOption) }}
                                        </flux:menu.checkbox>
                                    @endforeach
                                </flux:menu.checkbox.group>
                            </flux:menu>
                        </flux:dropdown>
                    </div>

                    <flux:error name="reasons" />
                </flux:field>

                <flux:select wire:model="severity" :label="__('How bad is it')">
                    @foreach (\App\Models\RoadFlag::SEVERITY_LABELS as $value => $label)
                        <flux:select.option :value="$value">{{ __($label) }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <flux:textarea
                wire:model="notes"
                :label="__('Provide a brief written explanation. This is the main piece the admin will review.')"
                {{-- :description="__('What a rider runs into, and where on the road. This is what the flag is judged on.')" --}}
                :placeholder="__('The bridge over the river has no shoulder with 50mph truck traffic.')"
                rows="4"
                data-test="flag-notes"
            />

            <div class="flex items-center gap-3">
                <flux:button type="submit" variant="primary" icon="flag" :disabled="! $this->hasSelection" data-test="submit-flag">
                    {{ __('Flag this road') }}
                </flux:button>

                <flux:text wire:loading wire:target="submit" class="text-sm">{{ __('Sending…') }}</flux:text>
            </div>
        </form>
    </div>

    <div>
        <flux:heading size="lg" class="mb-3">{{ __('Roads you have flagged') }}</flux:heading>

        @if ($this->flags->isEmpty())
            <div class="rounded-xl border border-dashed border-neutral-300 p-8 text-center dark:border-neutral-700">
                <flux:text data-test="no-flags">{{ __('You have not flagged any roads yet.') }}</flux:text>
            </div>
        @else
            <div class="grid gap-3">
                @foreach ($this->flags as $flag)
                    <div
                        class="flex flex-wrap items-start justify-between gap-4 rounded-xl border border-neutral-200 p-4 dark:border-neutral-700"
                        wire:key="flag-{{ $flag->id }}"
                        data-test="rider-flag"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <flux:badge size="sm" :color="$flag->statusColor()">
                                    {{ __($flag->statusLabel()) }}
                                </flux:badge>

                                <flux:heading size="sm">{{ $flag->reasonList() }}</flux:heading>

                                <flux:text class="text-sm tabular-nums">
                                    {{ number_format($flag->lengthKm(), 1) }} km ·
                                    {{ trans_choice('{1}:count road|[2,*]:count roads', $flag->segments_count, ['count' => $flag->segments_count]) }}
                                </flux:text>
                            </div>

                            <flux:text class="mt-2 text-sm">{{ $flag->notes }}</flux:text>

                            @if (filled($flag->review_note))
                                <flux:text class="mt-2 text-sm italic" data-test="review-note">
                                    <strong class="font-semibold">{{ __('Maintainer comment:') }}</strong>
                                    {{ $flag->review_note }}
                                </flux:text>
                            @endif

                        </div>

                        <div class="flex items-center gap-2">
                            <flux:button
                                size="sm"
                                variant="subtle"
                                icon="map-pin"
                                wire:click="showFlag({{ $flag->id }})"
                                :data-test="'show-flag-'.$flag->id"
                            >
                                {{ __('Show on map') }}
                            </flux:button>

                            @if ($flag->isResubmitRequested())
                                <flux:button
                                    size="sm"
                                    variant="primary"
                                    icon="arrow-path"
                                    wire:click="revise({{ $flag->id }})"
                                    :data-test="'revise-flag-'.$flag->id"
                                >
                                    {{ __('Edit and send again') }}
                                </flux:button>
                            @endif

                            @if ($flag->isPending())
                                <flux:button
                                    size="sm"
                                    variant="subtle"
                                    icon="trash"
                                    wire:click="withdraw({{ $flag->id }})"
                                    wire:confirm="{{ __('Withdraw this flag?') }}"
                                    :data-test="'withdraw-flag-'.$flag->id"
                                >
                                    <span class="sr-only">{{ __('Withdraw') }}</span>
                                </flux:button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{--
        What one already-flagged stretch says, for the overlay.

        Flux takes focus into the flyout, holds it there, and closes on a
        click outside or on escape. Its open state is bound to the component
        rather than kept in the browser on purpose: this page re-renders on
        every reason ticked and every road clicked, and a panel that holds
        its own hidden state does not reliably survive being morphed.
    --}}
    <flux:modal
        name="flagged-details"
        flyout
        wire:model.self="showingFlaggedDetails"
        class="md:w-96"
        data-test="flagged-details"
    >
        @if ($flaggedDetails !== null)
            <div class="space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge size="sm" :color="$flaggedDetails['status_color']">
                            {{ __($flaggedDetails['status_label']) }}
                        </flux:badge>

                        @if ($flaggedDetails['own'])
                            <flux:badge size="sm" variant="pill" color="violet" data-test="flagged-own">
                                {{ __('Your flag') }}
                            </flux:badge>
                        @endif
                    </div>

                    <flux:heading size="lg" class="mt-2">{{ $flaggedDetails['label'] }}</flux:heading>

                    <flux:text class="mt-1 text-sm tabular-nums">
                        {{ number_format($flaggedDetails['length_km'], 1) }} km
                        @if (filled($flaggedDetails['reported_on']))
                            · {{ __('reported :date', ['date' => $flaggedDetails['reported_on']]) }}
                        @endif
                    </flux:text>
                </div>

                <flux:separator />

                <div>
                    <flux:heading size="sm">{{ __('Issues Tags') }}</flux:heading>

                    <div class="mt-2 flex flex-wrap gap-2" data-test="flagged-reasons">
                        @foreach ($flaggedDetails['reasons'] as $reason)
                            <flux:badge
                                size="sm"
                                variant="pill"
                                color="amber"
                                wire:key="flagged-reason-{{ $loop->index }}"
                            >
                                {{ __($reason) }}
                            </flux:badge>
                        @endforeach
                    </div>
                </div>

                <div>
                    <flux:heading size="sm">{{ __('Severity') }}</flux:heading>

                    <flux:text class="mt-1">{{ __($flaggedDetails['severity_label']) }}</flux:text>
                </div>

                <div>
                    <flux:heading size="sm">{{ __('Description') }}</flux:heading>

                    <flux:text class="mt-1" data-test="flagged-notes">{{ $flaggedDetails['notes'] }}</flux:text>
                </div>
            </div>
        @endif
    </flux:modal>
</div>
