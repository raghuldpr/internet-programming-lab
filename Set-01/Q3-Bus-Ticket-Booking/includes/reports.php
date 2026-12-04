<?php

function showReport(array $records, string $group, array $sums = []): void
{
    $report = [];
    foreach ($records as $row) {
        $name = $group === 'day' ? substr($row['created'], 0, 10) : ($row[$group] ?? 'Other');
        $report[$name]['count'] = ($report[$name]['count'] ?? 0) + 1;
        foreach ($sums as $column) {
            $report[$name][$column] = ($report[$name][$column] ?? 0) + (float) ($row[$column] ?? 0);
        }
    }
    ksort($report);
    echo '<p>Total records: ' . count($records) . '</p><div class="table"><table><thead><tr><th>Group</th><th>Count</th>';
    foreach ($sums as $column) echo '<th>' . h(ucfirst(str_replace('_', ' ', $column))) . '</th>';
    echo '</tr></thead><tbody>';
    foreach ($report as $name => $values) {
        echo '<tr><td>' . h($name) . '</td><td>' . h($values['count']) . '</td>';
        foreach ($sums as $column) echo '<td>' . h(number_format($values[$column], 2)) . '</td>';
        echo '</tr>';
    }
    if (!$report) echo '<tr><td colspan="' . (2 + count($sums)) . '">No records yet.</td></tr>';
    echo '</tbody></table></div>';
}
