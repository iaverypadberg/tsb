<?php

namespace App\Actions\RoadFlags;

use App\Models\RoadFlag;
use Illuminate\Support\Facades\DB;

/**
 * What the pop-out says about one already-flagged stretch.
 *
 * The roads a flag covers are read back rather than carried along with the
 * drawn overlay: the overlay holds only the one label it draws the line
 * under, and a flag on a named road runs through several.
 *
 * Who raised the flag is left out on purpose. The point of the pop-out is
 * to tell a rider what is already known about a road so they do not report
 * it twice, and a name does nothing for that. Nowhere else in the app
 * attributes a report to a rider either: a road's page shows how many
 * reports it has, never whose.
 */
class FlaggedRoadDetails
{
    /**
     * The most road names one pop-out lists before it stops naming them.
     */
    private const MAX_LABELS = 4;

    /**
     * @return array{id: int, label: string, status: string, status_label: string, status_color: string, own: bool, reasons: list<string>, severity_label: string, length_km: float, reported_on: string, notes: string}
     */
    public function handle(RoadFlag $flag, bool $own): array
    {
        return [
            'id' => $flag->id,
            'label' => $this->label($flag),
            'status' => $flag->status,
            'status_label' => $flag->statusLabel(),
            'status_color' => $flag->statusColor(),
            'own' => $own,
            'reasons' => array_values($flag->reasons ?? []),
            'severity_label' => $flag->severityLabel(),
            'length_km' => $flag->lengthKm(),
            'reported_on' => $flag->created_at?->toFormattedDateString() ?? '',
            'notes' => $flag->notes,
        ];
    }

    /**
     * The roads the flag runs along, named once each.
     */
    private function label(RoadFlag $flag): string
    {
        $labels = DB::select(<<<'SQL'
            select distinct coalesce(rs.ref, rs.name, rs.highway_type) as label
            from road_flag_segments fs
            join road_segments rs on rs.id = fs.road_segment_id
            where fs.road_flag_id = :flag_id
            order by label
        SQL, ['flag_id' => $flag->id]);

        $names = array_map(
            fn (object $row): string => (string) ((array) $row)['label'],
            $labels,
        );

        if ($names === []) {
            return 'Road';
        }

        return count($names) > self::MAX_LABELS
            ? implode(' · ', array_slice($names, 0, self::MAX_LABELS)).' …'
            : implode(' · ', $names);
    }
}
