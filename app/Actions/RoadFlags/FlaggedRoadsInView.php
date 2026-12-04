<?php

namespace App\Actions\RoadFlags;

use App\Models\RoadFlag;
use App\Models\RoadFlagSegment;
use App\Models\User;
use App\Policies\RoadFlagPolicy;
use Illuminate\Support\Facades\DB;

/**
 * The flags already covering roads under the map's current view.
 *
 * What comes back is deliberately narrower than what is in the table. An
 * accepted flag is already public: it counts towards the road's danger
 * score, and every rider routed around that road is reading the result of
 * it. A flag nobody has reviewed yet is not public, and neither is the
 * rider who raised it, so only a rider's own unreviewed flags come back to
 * them. {@see RoadFlagPolicy::viewOnMap()} applies the same
 * rule to one flag when the pop-out asks for its specifics.
 *
 * Only the stretches inside the view are returned, not every stretch of
 * every flag reaching into it. A flag on a named road can cover a couple of
 * hundred ways, and sending all of them so that one can be drawn on screen
 * is how an overlay ends up slower than the map underneath it.
 */
class FlaggedRoadsInView
{
    /**
     * The most flags one view will draw. Worst first, so a view busier than
     * this still shows the ones a rider most needs to know are there.
     */
    public const MAX_FLAGS = 150;

    /**
     * The most stretches one view will fetch before the flags are grouped
     * back together. A cap on flags alone is no protection: one flag can be
     * hundreds of ways, so the row count is what has to be bounded.
     */
    public const MAX_STRETCHES = 1_200;

    /**
     * @return array{flags: list<array{id: int, label: string, status: string, own: bool, parts: list<array{coordinates: list<array{float, float}>}>}>, capped: bool}
     */
    public function handle(User $viewer, float $south, float $west, float $north, float $east): array
    {
        $rows = DB::select(<<<'SQL'
            select
                f.id,
                f.status,
                f.user_id,
                coalesce(rs.ref, rs.name, rs.highway_type) as label,
                ST_AsGeoJSON(ST_SimplifyPreserveTopology(fs.geom, :tolerance)) as geojson
            from road_flag_segments fs
            join road_flags f on f.id = fs.road_flag_id
            join road_segments rs on rs.id = fs.road_segment_id
            where fs.geom && ST_MakeEnvelope(:west, :south, :east, :north, 4326)
              and (f.status = :accepted or f.user_id = :viewer)
            order by f.severity desc, f.id, fs.id
            limit :limit
        SQL, [
            'tolerance' => RoadFlagSegment::MAP_SIMPLIFY_TOLERANCE_DEGREES,
            'west' => $west,
            'south' => $south,
            'east' => $east,
            'north' => $north,
            'accepted' => RoadFlag::STATUS_ACCEPTED,
            'viewer' => $viewer->id,
            'limit' => self::MAX_STRETCHES,
        ]);

        return [
            'flags' => $this->groupByFlag($rows, $viewer),
            'capped' => count($rows) >= self::MAX_STRETCHES,
        ];
    }

    /**
     * Collect each flag's stretches into one entry.
     *
     * A flag is drawn as a single line however many ways it covers, so that
     * clicking anywhere along it asks about the one flag, and so that the
     * white casing under it is not nicked by a join at every way.
     *
     * @param  array<int, object>  $rows  As `DB::select` hands them back.
     * @return list<array{id: int, label: string, status: string, own: bool, parts: list<array{coordinates: list<array{float, float}>}>}>
     */
    private function groupByFlag(array $rows, User $viewer): array
    {
        $flags = [];

        foreach ($rows as $row) {
            $values = (array) $row;
            $id = (int) $values['id'];

            if (! isset($flags[$id])) {
                // The cap counts flags, and a flag already being drawn is
                // not a new one, so its remaining stretches still arrive.
                if (count($flags) >= self::MAX_FLAGS) {
                    continue;
                }

                $flags[$id] = [
                    'id' => $id,
                    'label' => (string) ($values['label'] ?? 'Road'),
                    'status' => (string) $values['status'],
                    'own' => (int) $values['user_id'] === $viewer->id,
                    'parts' => [],
                ];
            }

            $flags[$id]['parts'][] = [
                'coordinates' => RoadFlagSegment::leafletCoordinates($values['geojson']),
            ];
        }

        return array_values($flags);
    }
}
