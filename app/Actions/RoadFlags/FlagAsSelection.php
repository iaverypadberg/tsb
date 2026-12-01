<?php

namespace App\Actions\RoadFlags;

use App\Models\RoadFlag;
use App\Models\RoadSegment;
use Illuminate\Support\Facades\DB;

/**
 * Puts a flag that has already been submitted back into the shape the
 * flagging form works in, so a rider can pick up a rejected flag and send
 * a corrected one without drawing the road again.
 *
 * The form holds a road as the ways it covers plus two fractions along it,
 * while a stored flag holds a start and end on each way it crosses. Going
 * back the other way means re-tracing the road the flag sits on and asking
 * where the stored stretch begins and ends along it: a trimmed flag only
 * stores the ways its stretch actually reaches, so the ways alone would
 * hand the rider a longer piece of road than they reported.
 */
class FlagAsSelection
{
    /**
     * How close to an end of the road counts as reaching it. Recovering
     * fractions through merge and locate does not land exactly on 0 or 1,
     * and a whole-road flag must come back whole rather than trimmed by a
     * millimetre.
     */
    private const END_TOLERANCE = 0.0001;

    public function __construct(private TraceRoad $traceRoad) {}

    /**
     * The ways to select and where the two ends sit along them, or null for
     * a flag whose roads have since gone from the map.
     *
     * @return array{road_segment_ids: list<int>, trim_start: float, trim_end: float}|null
     */
    public function handle(RoadFlag $flag): ?array
    {
        $storedWayIds = $this->storedWayIds($flag);

        if ($storedWayIds === []) {
            return null;
        }

        $roadWayIds = $this->wholeRoad($storedWayIds);
        [$start, $end] = $this->endsAlong($flag, $roadWayIds);

        return [
            'road_segment_ids' => $roadWayIds,
            'trim_start' => $start,
            'trim_end' => $end,
        ];
    }

    /**
     * The ways the flag is stored against that are still on the map.
     *
     * @return list<int>
     */
    private function storedWayIds(RoadFlag $flag): array
    {
        $ids = DB::select(<<<'SQL'
            select fs.road_segment_id as id
            from road_flag_segments fs
            join road_segments rs on rs.id = fs.road_segment_id
            where fs.road_flag_id = ?
            group by fs.road_segment_id
            order by fs.road_segment_id
        SQL, [$flag->id]);

        return array_values(array_map(
            fn (object $row): int => (int) ((array) $row)['id'],
            $ids,
        ));
    }

    /**
     * The whole road the flag sits on, traced the same way a click on the
     * map traces one, so the rider can drag the ends back out again.
     *
     * A road that no longer traces over everything the flag covers — the
     * map has been reimported since, or the road has been split — falls
     * back to the stored ways, which are at least what was reported.
     *
     * @param  list<int>  $storedWayIds
     * @return list<int>
     */
    private function wholeRoad(array $storedWayIds): array
    {
        $first = RoadSegment::query()->find($storedWayIds[0]);

        if ($first === null || ($first->ref ?? $first->name) === null) {
            return $storedWayIds;
        }

        $traced = $this->traceRoad->handle($storedWayIds[0]);

        return array_diff($storedWayIds, $traced) === [] ? $traced : $storedWayIds;
    }

    /**
     * Where the flag's stretch starts and ends along the merged road.
     *
     * @param  list<int>  $roadWayIds
     * @return array{float, float}
     */
    private function endsAlong(RoadFlag $flag, array $roadWayIds): array
    {
        $row = DB::selectOne(<<<'SQL'
            with ways as (
                select id, geom from road_segments where id = any(:ids::bigint[])
            ),
            road as (
                select geom from (
                    select (ST_Dump(ST_LineMerge(ST_Collect(geom order by id)))).geom as geom
                    from ways
                ) runs
                order by ST_Length(geom) desc
                limit 1
            ),
            ends as (
                select
                    ST_LineLocatePoint(r.geom, ST_StartPoint(fs.geom)) as a,
                    ST_LineLocatePoint(r.geom, ST_EndPoint(fs.geom)) as b
                from road_flag_segments fs
                cross join road r
                where fs.road_flag_id = :flag_id
            )
            select min(least(a, b)) as trim_start, max(greatest(a, b)) as trim_end
            from ends
        SQL, [
            'ids' => '{'.implode(',', $roadWayIds).'}',
            'flag_id' => $flag->id,
        ]);

        $values = (array) $row;

        if (! isset($values['trim_start'], $values['trim_end'])) {
            return [0.0, 1.0];
        }

        return [
            $this->snap((float) $values['trim_start'], 0.0),
            $this->snap((float) $values['trim_end'], 1.0),
        ];
    }

    /**
     * Pull an end that all but reaches the end of the road onto it.
     */
    private function snap(float $fraction, float $end): float
    {
        $fraction = max(0.0, min(1.0, $fraction));

        return abs($fraction - $end) < self::END_TOLERANCE ? $end : $fraction;
    }
}
