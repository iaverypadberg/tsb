<?php

use App\Actions\RoadFlags\RoadSegmentsInView;
use App\Actions\RoadFlags\SelectRoad;
use App\Actions\RoadFlags\StoreRoadFlag;
use App\Models\RoadFlag;
use App\Models\RoadSegment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

/**
 * A north-south way running between two latitudes, roughly 1.1 km of road
 * per hundredth of a degree.
 *
 * @param  array<string, mixed>  $attributes
 */
function wayBetween(float $fromLatitude, float $toLatitude, array $attributes = []): RoadSegment
{
    return RoadSegment::factory()
        ->between($fromLatitude, -72.58, $toLatitude, -72.58)
        ->create($attributes);
}

/**
 * A flag over one whole way, laid down with its geometry the way the page
 * lays one down, so that the overlay's spatial query has something to find.
 */
function flagOn(
    RoadSegment $segment,
    User $rider,
    string $status = RoadFlag::STATUS_PENDING,
    string $notes = 'The bridge parapet pushes you out into the lane.',
): RoadFlag {
    $flag = app(StoreRoadFlag::class)->handle(
        $rider,
        app(SelectRoad::class)->forSegments([$segment->id]),
        ['No shoulder'],
        4,
        $notes,
    );

    if ($status !== RoadFlag::STATUS_PENDING) {
        $flag->update(['status' => $status]);
    }

    return $flag;
}

/**
 * What the overlay draws over the usual test view.
 *
 * @return array{flags: list<array<string, mixed>>, capped: bool}
 */
function overlayInView(bool $on = true, ?int $zoom = null): array
{
    return Livewire::test('pages::flags.index')
        ->set('showFlagged', $on)
        ->call(
            'flaggedRoadsInView',
            44.25,
            -72.59,
            44.28,
            -72.57,
            $zoom ?? RoadSegmentsInView::MIN_ZOOM,
        )
        ->effects['returns'][0];
}

it('shows the flagging page', function () {
    $this->get(route('flags.index'))
        ->assertOk()
        ->assertSee('Flag a dangerous road')
        ->assertSee('Click a road to select all of it.');
});

it('hands the map the component that drives it', function () {
    $this->get(route('flags.index'))
        ->assertOk()
        ->assertSee('x-data="segmentFlagger(', escape: false)
        ->assertSee('wire:ignore', escape: false);
});

it('sends the roads under the map', function () {
    $segment = wayBetween(44.26, 44.27, ['name' => 'Elm Street']);

    $roads = Livewire::test('pages::flags.index')
        ->call('roadsInView', 44.25, -72.59, 44.28, -72.57, RoadSegmentsInView::MIN_ZOOM)
        ->effects['returns'][0];

    expect($roads['zoomed_out'])->toBeFalse()
        ->and($roads['capped'])->toBeFalse()
        ->and($roads['roads'])->toHaveCount(1)
        ->and($roads['roads'][0]['id'])->toBe($segment->id)
        ->and($roads['roads'][0]['label'])->toBe('Elm Street')
        ->and($roads['roads'][0]['coordinates'][0])->toEqualCanonicalizing([44.26, -72.58]);
});

it('asks the rider to zoom in rather than sending a region of roads', function () {
    wayBetween(44.26, 44.27);

    $roads = Livewire::test('pages::flags.index')
        ->call('roadsInView', 44.25, -72.59, 44.28, -72.57, RoadSegmentsInView::MIN_ZOOM - 1)
        ->effects['returns'][0];

    expect($roads['zoomed_out'])->toBeTrue()
        ->and($roads['roads'])->toBe([]);
});

it('takes a click as the whole road, not just the way clicked', function () {
    $first = wayBetween(44.26, 44.27, ['name' => 'Route 12', 'ref' => 'VT 12']);
    $second = wayBetween(44.27, 44.28, ['name' => 'Route 12', 'ref' => 'VT 12']);
    $elsewhere = wayBetween(44.40, 44.41, ['name' => 'Other Road', 'ref' => null]);

    $component = Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id);

    expect($component->get('selectedSegmentIds'))
        ->toEqualCanonicalizing([$first->id, $second->id])
        ->not->toContain($elsewhere->id);

    expect($component->get('selectionSummary')['label'])->toBe('VT 12');
});

it('leaves out a branch that only shares the road\'s name', function () {
    $first = wayBetween(44.26, 44.27, ['ref' => 'VT 12']);
    $second = wayBetween(44.27, 44.28, ['ref' => 'VT 12']);

    // A spur leaving the same junction, carrying the same number.
    $spur = RoadSegment::factory()
        ->between(44.27, -72.58, 44.275, -72.57)
        ->create(['ref' => 'VT 12']);

    $component = Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id);

    expect($component->get('selectedSegmentIds'))
        ->toEqualCanonicalizing([$first->id, $second->id])
        ->not->toContain($spur->id);
});

it('leaves a nameless way on its own rather than walking the lanes around it', function () {
    $lane = wayBetween(44.26, 44.27, ['name' => null, 'ref' => null]);
    wayBetween(44.27, 44.28, ['name' => null, 'ref' => null]);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $lane->id)
        ->assertSet('selectedSegmentIds', [$lane->id]);
});

it('trims the road to where the ends were dragged', function () {
    $segment = wayBetween(44.26, 44.27, ['name' => 'Bridge Road']);

    $component = Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id);

    $whole = $component->get('selectionSummary')['length_m'];

    $component->call('setTrim', 0.25, 0.75);

    expect($component->get('selectionSummary')['length_m'])
        ->toBeGreaterThan((int) ($whole * 0.45))
        ->toBeLessThan((int) ($whole * 0.55));
});

it('trims across every way the stretch runs over', function () {
    $first = wayBetween(44.26, 44.27, ['ref' => 'VT 12']);
    $second = wayBetween(44.27, 44.28, ['ref' => 'VT 12']);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id)
        ->call('setTrim', 0.25, 0.75)
        ->set('reasons', ['Fast traffic'])
        ->set('notes', 'The middle of this road is where the trouble is.')
        ->call('submit')
        ->assertHasNoErrors();

    $parts = RoadFlag::sole()->segments;

    expect($parts)->toHaveCount(2)
        ->and($parts->pluck('road_segment_id')->all())->toEqualCanonicalizing([$first->id, $second->id])
        ->and($parts->every(fn ($part): bool => $part->isPartial()))->toBeTrue();
});

it('gives back the whole road when it is clicked again', function () {
    $segment = wayBetween(44.26, 44.27);

    $component = Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id);

    $whole = $component->get('selectionSummary')['length_m'];

    $component->call('setTrim', 0.4, 0.6)
        ->call('selectRoad', $segment->id)
        ->assertSet('trimStart', 0.0)
        ->assertSet('trimEnd', 1.0);

    expect($component->get('selectionSummary')['length_m'])->toBe($whole);
});

it('will not trim a road down to nothing', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->call('setTrim', 0.5, 0.5001)
        ->assertSet('trimStart', 0.0)
        ->assertSet('trimEnd', 1.0);
});

it('has nothing to trim until a road is selected', function () {
    Livewire::test('pages::flags.index')
        ->call('setTrim', 0.2, 0.8)
        ->assertSet('trimStart', 0.0)
        ->assertSet('trimEnd', 1.0)
        ->assertSet('selectionSummary', null);
});

it('stores a whole-road flag for review', function () {
    $first = wayBetween(44.26, 44.27, ['ref' => 'VT 12']);
    $second = wayBetween(44.27, 44.28, ['ref' => 'VT 12']);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id)
        ->set('reasons', ['No shoulder', 'Fast traffic'])
        ->set('severity', 4)
        ->set('notes', 'Trucks come over the rise with nowhere for a rider to go.')
        ->call('submit')
        ->assertHasNoErrors();

    $flag = RoadFlag::sole();

    expect($flag->user_id)->toBe($this->user->id)
        ->and($flag->reasons)->toBe(['No shoulder', 'Fast traffic'])
        ->and($flag->status)->toBe(RoadFlag::STATUS_PENDING)
        ->and($flag->severity)->toBe(4)
        ->and($flag->length_m)->toBeGreaterThan(2_000)
        ->and($flag->roadSegments->pluck('id')->all())->toEqualCanonicalizing([$first->id, $second->id]);

    expect($flag->segments->every(fn ($segment): bool => ! $segment->isPartial()))->toBeTrue();
});

it('stores where along the road a trimmed flag falls', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->call('setTrim', 0.2, 0.8)
        ->set('reasons', ['Narrow bridge'])
        ->set('notes', 'The bridge parapet pushes you into the lane here.')
        ->call('submit')
        ->assertHasNoErrors();

    $part = RoadFlag::sole()->segments()->sole();

    expect($part->isPartial())->toBeTrue()
        ->and($part->start_fraction)->toBeGreaterThan(0.15)
        ->and($part->start_fraction)->toBeLessThan(0.25)
        ->and($part->end_fraction)->toBeGreaterThan(0.75)
        ->and($part->end_fraction)->toBeLessThan(0.85)
        ->and($part->length_m)->toBeGreaterThan(500);
});

it('changes no danger score until someone has read it', function () {
    $segment = wayBetween(44.26, 44.27, ['danger_score' => 20, 'base_danger_score' => 20]);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Heavy truck traffic'])
        ->set('severity', 5)
        ->set('notes', 'This road is the worst in the county for riding.')
        ->call('submit')
        ->assertHasNoErrors();

    expect($segment->refresh()->danger_score)->toBe(20);
});

it('will not take a flag without saying what is wrong with the road', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', [])
        ->set('notes', 'Something about this road is not right at all.')
        ->call('submit')
        ->assertHasErrors('reasons');

    expect(RoadFlag::count())->toBe(0);
});

it('shows every chosen reason in the bank, and lets one be taken out', function () {
    // Every reason is always in the dropdown, so the bank is told apart by
    // the button that takes one back out again.
    $component = Livewire::test('pages::flags.index')
        ->set('reasons', ['No shoulder', 'Fast traffic', 'Blind bend'])
        ->assertSeeHtml("removeReason('No shoulder')")
        ->assertSeeHtml("removeReason('Fast traffic')")
        ->assertSeeHtml("removeReason('Blind bend')");

    $component->call('removeReason', 'Fast traffic')
        ->assertSet('reasons', ['No shoulder', 'Blind bend'])
        ->assertDontSeeHtml("removeReason('Fast traffic')")
        ->assertSeeHtml("removeReason('No shoulder')");
});

it('starts with no reason chosen', function () {
    Livewire::test('pages::flags.index')
        ->assertSet('reasons', [])
        ->assertDontSeeHtml('removeReason(');
});

it('clears the form once a flag has been sent', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'The surface has broken up along the whole of this stretch.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('reasons', [])
        ->assertSet('notes', '');
});

it('will not take a reason it does not know', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Haunted'])
        ->set('notes', 'Something about this road is not right at all.')
        ->call('submit')
        ->assertHasErrors('reasons.0');

    expect(RoadFlag::count())->toBe(0);
});

it('will not take a flag with nothing selected', function () {
    Livewire::test('pages::flags.index')
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'There is something wrong with a road around here somewhere.')
        ->call('submit')
        ->assertHasErrors('selection');

    expect(RoadFlag::count())->toBe(0);
});

it('will not take a flag without something an admin can judge it by', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'bad road')
        ->call('submit')
        ->assertHasErrors('notes');

    expect(RoadFlag::count())->toBe(0);
});

it('lets a rider withdraw a flag nobody has acted on', function () {
    $flag = RoadFlag::factory()->for($this->user)->create();

    Livewire::test('pages::flags.index')
        ->call('withdraw', $flag->id);

    expect(RoadFlag::count())->toBe(0);
});

it('will not withdraw a flag once it has been accepted', function () {
    $flag = RoadFlag::factory()->for($this->user)->accepted()->create();

    Livewire::test('pages::flags.index')
        ->call('withdraw', $flag->id)
        ->assertForbidden();

    expect(RoadFlag::count())->toBe(1);
});

it('will not withdraw somebody else\'s flag', function () {
    $flag = RoadFlag::factory()->create();

    Livewire::test('pages::flags.index')
        ->call('withdraw', $flag->id)
        ->assertForbidden();

    expect(RoadFlag::count())->toBe(1);
});

it('shows a rider only their own flags', function () {
    RoadFlag::factory()->for($this->user)->create(['notes' => 'My own report about the bridge.']);
    RoadFlag::factory()->create(['notes' => 'Somebody else about another road.']);

    $this->get(route('flags.index'))
        ->assertOk()
        ->assertSee('My own report about the bridge.')
        ->assertDontSee('Somebody else about another road.');
});

it('corrects the flag a maintainer sent back, in place', function () {
    $first = wayBetween(44.26, 44.27, ['ref' => 'VT 12']);
    wayBetween(44.27, 44.28, ['ref' => 'VT 12']);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id)
        ->set('reasons', ['No shoulder'])
        ->set('severity', 3)
        ->set('notes', 'Trucks come over the rise with nowhere to go.')
        ->call('submit')
        ->assertHasNoErrors();

    $flag = RoadFlag::sole();
    $flag->update([
        'status' => RoadFlag::STATUS_RESUBMIT_REQUESTED,
        'reviewed_at' => now(),
        'review_note' => 'Which stretch do you mean?',
    ]);

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertSet('reasons', ['No shoulder'])
        ->assertSet('severity', 3)
        ->assertSet('notes', 'Trucks come over the rise with nowhere to go.')
        ->set('reasons', ['No shoulder', 'Fast traffic'])
        ->set('severity', 4)
        ->set('notes', 'The mile north of the village has no shoulder at all.')
        ->call('submit')
        ->assertHasNoErrors();

    expect(RoadFlag::count())->toBe(1);

    $corrected = RoadFlag::sole();

    expect($corrected->id)->toBe($flag->id)
        ->and($corrected->status)->toBe(RoadFlag::STATUS_PENDING)
        ->and($corrected->reasons)->toBe(['No shoulder', 'Fast traffic'])
        ->and($corrected->severity)->toBe(4)
        ->and($corrected->notes)->toBe('The mile north of the village has no shoulder at all.')
        ->and($corrected->review_note)->toBeNull()
        ->and($corrected->reviewed_at)->toBeNull()
        ->and($corrected->reviewed_by_id)->toBeNull();
});

it('brings back only the stretch a trimmed flag covered', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->call('setTrim', 0.2, 0.8)
        ->set('reasons', ['Narrow bridge'])
        ->set('notes', 'The bridge parapet pushes you into the lane here.')
        ->call('submit')
        ->assertHasNoErrors();

    $handedBack = RoadFlag::sole();
    $handedBack->update(['status' => RoadFlag::STATUS_RESUBMIT_REQUESTED]);

    Livewire::test('pages::flags.index')
        ->call('revise', $handedBack->id)
        ->call('submit')
        ->assertHasNoErrors();

    $part = RoadFlag::sole()->segments()->sole();

    expect($part->isPartial())->toBeTrue()
        ->and($part->start_fraction)->toBeGreaterThan(0.15)
        ->and($part->start_fraction)->toBeLessThan(0.25)
        ->and($part->end_fraction)->toBeGreaterThan(0.75)
        ->and($part->end_fraction)->toBeLessThan(0.85);
});

it('brings the form back into view when a flag is loaded into it', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'Frost heaves across both lanes for most of a mile.')
        ->call('submit');

    $handedBack = RoadFlag::sole();
    $handedBack->update(['status' => RoadFlag::STATUS_RESUBMIT_REQUESTED]);

    Livewire::test('pages::flags.index')
        ->call('revise', $handedBack->id)
        ->assertDispatched('flag-form-focus');
});

it('will not send a flag again while it is still waiting to be read', function () {
    $flag = RoadFlag::factory()->for($this->user)->create();

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertForbidden();
});

it('will not send an accepted flag again', function () {
    $flag = RoadFlag::factory()->for($this->user)->accepted()->create();

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertForbidden();
});

it('will not send somebody else\'s flag again', function () {
    $flag = RoadFlag::factory()->resubmitRequested()->create();

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertForbidden();
});

it('says so rather than loading a flag whose roads have gone', function () {
    $flag = RoadFlag::factory()->for($this->user)->resubmitRequested()->create();

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertHasNoErrors()
        ->assertSet('selectedSegmentIds', [])
        ->assertSet('notes', '');
});

it('offers a second go only on a flag a maintainer asked to see again', function () {
    $handedBack = RoadFlag::factory()->for($this->user)->resubmitRequested()->create();
    $pending = RoadFlag::factory()->for($this->user)->create();
    $rejected = RoadFlag::factory()->for($this->user)->rejected()->create();

    $this->get(route('flags.index'))
        ->assertOk()
        ->assertSee('revise-flag-'.$handedBack->id)
        ->assertDontSee('revise-flag-'.$pending->id)
        ->assertDontSee('revise-flag-'.$rejected->id);
});

it('will not send a rejected flag again, because rejecting is final', function () {
    $flag = RoadFlag::factory()->for($this->user)->rejected()->create();

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertForbidden();
});

it('redraws what the flag covers when the rider picks a different road', function () {
    $first = wayBetween(44.26, 44.27, ['name' => 'Elm Street']);
    $second = wayBetween(44.30, 44.31, ['name' => 'Hollow Road']);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $first->id)
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'Frost heaves across both lanes for most of a mile.')
        ->call('submit');

    $flag = RoadFlag::sole();
    $flag->update(['status' => RoadFlag::STATUS_RESUBMIT_REQUESTED]);

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertSet('revisingFlagId', $flag->id)
        ->call('selectRoad', $second->id)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('revisingFlagId', null);

    expect(RoadFlag::count())->toBe(1)
        ->and($flag->refresh()->roadSegments->pluck('id')->all())->toBe([$second->id])
        ->and($flag->segments()->count())->toBe(1)
        ->and($flag->length_m)->toBeGreaterThan(500);
});

it('takes the button away once the flag is back in the queue', function () {
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Poor surface'])
        ->set('notes', 'Frost heaves across both lanes for most of a mile.')
        ->call('submit');

    $flag = RoadFlag::sole();
    $flag->update(['status' => RoadFlag::STATUS_RESUBMIT_REQUESTED]);

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->call('submit')
        ->assertHasNoErrors();

    $this->get(route('flags.index'))
        ->assertOk()
        ->assertDontSee('revise-flag-'.$flag->id);

    Livewire::test('pages::flags.index')
        ->call('revise', $flag->id)
        ->assertForbidden();
});

it('takes a flag as new when the id sent back is not the rider\'s to correct', function () {
    $segment = wayBetween(44.26, 44.27);
    $someoneElses = RoadFlag::factory()->resubmitRequested()->create();

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('reasons', ['Fast traffic'])
        ->set('notes', 'Cars come through the village far faster than posted.')
        ->set('revisingFlagId', $someoneElses->id)
        ->call('submit')
        ->assertHasNoErrors();

    expect($someoneElses->refresh()->status)->toBe(RoadFlag::STATUS_RESUBMIT_REQUESTED)
        ->and($someoneElses->notes)->not->toBe('Cars come through the village far faster than posted.')
        ->and(RoadFlag::query()->where('user_id', $this->user->id)->count())->toBe(1);
});

it('drops the flag being corrected when the rider clears the selection', function () {
    $handedBack = RoadFlag::factory()->for($this->user)->resubmitRequested()->create();
    $segment = wayBetween(44.26, 44.27);

    Livewire::test('pages::flags.index')
        ->call('selectRoad', $segment->id)
        ->set('revisingFlagId', $handedBack->id)
        ->call('clearSelection')
        ->assertSet('revisingFlagId', null);
});

it('starts with the flagged-roads overlay switched off', function () {
    Livewire::test('pages::flags.index')
        ->assertSet('showFlagged', false)
        ->assertSee('Show flagged roads')
        ->assertDontSee('Accepted — already counting towards the road\'s score');
});

it('switches the overlay on and tells the map to draw it', function () {
    Livewire::test('pages::flags.index')
        ->call('toggleFlaggedRoads')
        ->assertSet('showFlagged', true)
        ->assertDispatched('flagged-overlay', visible: true)
        ->assertSee('Hide flagged roads')
        ->assertSee('Click a marked road to read what was reported about it.');
});

it('switches the overlay back off', function () {
    Livewire::test('pages::flags.index')
        ->call('toggleFlaggedRoads')
        ->call('toggleFlaggedRoads')
        ->assertSet('showFlagged', false)
        ->assertDispatched('flagged-overlay', visible: false);
});

it('draws another rider\'s accepted flag on the overlay', function () {
    $segment = wayBetween(44.26, 44.27, ['name' => 'Elm Street']);
    $flag = flagOn($segment, User::factory()->create(), RoadFlag::STATUS_ACCEPTED);

    $overlay = overlayInView();

    expect($overlay['capped'])->toBeFalse()
        ->and($overlay['flags'])->toHaveCount(1)
        ->and($overlay['flags'][0]['id'])->toBe($flag->id)
        ->and($overlay['flags'][0]['status'])->toBe(RoadFlag::STATUS_ACCEPTED)
        ->and($overlay['flags'][0]['own'])->toBeFalse()
        ->and($overlay['flags'][0]['label'])->toBe('Elm Street')
        ->and($overlay['flags'][0]['parts'][0]['coordinates'])->not->toBeEmpty();
});

it('draws the rider\'s own flag before anybody has read it', function () {
    $segment = wayBetween(44.26, 44.27, ['name' => 'Elm Street']);
    $flag = flagOn($segment, $this->user);

    $overlay = overlayInView();

    expect($overlay['flags'])->toHaveCount(1)
        ->and($overlay['flags'][0]['id'])->toBe($flag->id)
        ->and($overlay['flags'][0]['status'])->toBe(RoadFlag::STATUS_PENDING)
        ->and($overlay['flags'][0]['own'])->toBeTrue();
});

it('keeps another rider\'s unread flag off the overlay', function () {
    $someoneElse = User::factory()->create();

    flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), $someoneElse);
    flagOn(wayBetween(44.265, 44.275, ['name' => 'Oak Lane']), $someoneElse, RoadFlag::STATUS_REJECTED);
    flagOn(wayBetween(44.262, 44.272, ['name' => 'Mill Road']), $someoneElse, RoadFlag::STATUS_RESUBMIT_REQUESTED);

    expect(overlayInView()['flags'])->toBe([]);
});

it('sends nothing for the overlay while it is switched off', function () {
    flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), $this->user, RoadFlag::STATUS_ACCEPTED);

    expect(overlayInView(on: false)['flags'])->toBe([]);
});

it('sends nothing for the overlay when the map is zoomed out', function () {
    flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), $this->user, RoadFlag::STATUS_ACCEPTED);

    expect(overlayInView(zoom: RoadSegmentsInView::MIN_ZOOM - 1)['flags'])->toBe([]);
});

it('leaves out a flag whose roads are nowhere near the view', function () {
    flagOn(wayBetween(43.10, 43.11, ['name' => 'Far Away Road']), $this->user, RoadFlag::STATUS_ACCEPTED);

    expect(overlayInView()['flags'])->toBe([]);
});

it('opens the pop-out on an accepted flag with what was reported', function () {
    $segment = wayBetween(44.26, 44.27, ['name' => 'Elm Street']);
    $flag = flagOn(
        $segment,
        User::factory()->create(),
        RoadFlag::STATUS_ACCEPTED,
        'Logging trucks cross the centre line on the bend.',
    );

    Livewire::test('pages::flags.index')
        ->call('showFlaggedDetails', $flag->id)
        ->assertSet('showingFlaggedDetails', true)
        ->assertSet('flaggedDetails.own', false)
        ->assertSee('Elm Street')
        ->assertSee('Accepted')
        ->assertSee('No shoulder')
        ->assertSee('Dangerous')
        ->assertSee('Logging trucks cross the centre line on the bend.')
        ->assertDontSee('Your flag');
});

it('marks the pop-out as the rider\'s own flag when it is theirs', function () {
    $flag = flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), $this->user);

    Livewire::test('pages::flags.index')
        ->call('showFlaggedDetails', $flag->id)
        ->assertSet('showingFlaggedDetails', true)
        ->assertSet('flaggedDetails.own', true)
        ->assertSee('Your flag')
        ->assertSee('Waiting');
});

it('refuses the pop-out on another rider\'s unread flag', function () {
    $flag = flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), User::factory()->create());

    Livewire::test('pages::flags.index')
        ->call('showFlaggedDetails', $flag->id)
        ->assertForbidden();
});

it('names every road a flag runs along in the pop-out', function () {
    $first = wayBetween(44.26, 44.27, ['ref' => 'VT 12']);
    wayBetween(44.27, 44.28, ['ref' => 'VT 12']);

    $flag = flagOn($first, $this->user, RoadFlag::STATUS_ACCEPTED);

    Livewire::test('pages::flags.index')
        ->call('showFlaggedDetails', $flag->id)
        ->assertSet('flaggedDetails.label', 'VT 12');
});

it('puts the pop-out away when the overlay is switched off', function () {
    $flag = flagOn(wayBetween(44.26, 44.27, ['name' => 'Elm Street']), $this->user);

    Livewire::test('pages::flags.index')
        ->call('toggleFlaggedRoads')
        ->call('showFlaggedDetails', $flag->id)
        ->assertSet('showingFlaggedDetails', true)
        ->call('toggleFlaggedRoads')
        ->assertSet('showingFlaggedDetails', false)
        ->assertSet('flaggedDetails', null);
});
