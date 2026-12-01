<?php

namespace App\Actions\RoadFlags;

use App\Models\RoadFlag;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Records what a rider picked out on the map, and why.
 */
class StoreRoadFlag
{
    public function __construct(private WriteFlagSegments $writeSegments) {}

    /**
     * @param  list<string>  $reasons  Everything the rider says is wrong
     *                                 with the road.
     */
    public function handle(
        User $user,
        RoadSelection $selection,
        array $reasons,
        int $severity,
        string $notes,
    ): RoadFlag {
        return DB::transaction(function () use ($user, $selection, $reasons, $severity, $notes): RoadFlag {
            $flag = RoadFlag::create([
                'user_id' => $user->id,
                'reasons' => $reasons,
                'severity' => $severity,
                'notes' => $notes,
                'status' => RoadFlag::STATUS_PENDING,
            ]);

            $this->writeSegments->handle($flag, $selection);

            return $flag->refresh();
        });
    }
}
