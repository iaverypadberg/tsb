<?php

namespace App\Actions\RoadFlags;

use App\Models\RoadFlag;
use Illuminate\Support\Facades\DB;

/**
 * Puts a rider's corrections into the flag a maintainer asked them for.
 *
 * The flag itself is the thing being reviewed, so a correction belongs in
 * it rather than beside it: one road, one claim, one row, whatever it took
 * to get it right. What the flag covers is redrawn from the new selection,
 * and the decision that sent it back is wiped — reviewed by nobody, as it
 * was before anyone read it — because it goes to the back of the queue to
 * be read again from scratch.
 *
 * No score moves here. A flag only reaches this point after a maintainer
 * has handed it back, which already took its reports and its weight on the
 * roads away, so there is nothing left to take.
 */
class UpdateRoadFlag
{
    public function __construct(private WriteFlagSegments $writeSegments) {}

    /**
     * @param  list<string>  $reasons  Everything the rider says is wrong
     *                                 with the road.
     */
    public function handle(
        RoadFlag $flag,
        RoadSelection $selection,
        array $reasons,
        int $severity,
        string $notes,
    ): RoadFlag {
        return DB::transaction(function () use ($flag, $selection, $reasons, $severity, $notes): RoadFlag {
            $flag->update([
                'reasons' => $reasons,
                'severity' => $severity,
                'notes' => $notes,
                'status' => RoadFlag::STATUS_PENDING,
                'reviewed_by_id' => null,
                'reviewed_at' => null,
                'review_note' => null,
            ]);

            $this->writeSegments->handle($flag, $selection);

            return $flag->refresh();
        });
    }
}
