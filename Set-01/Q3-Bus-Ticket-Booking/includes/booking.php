<?php

function bookingsInSlot(array $data, string $key, string $resource, string $start, string $end, string $time, string $exclude = ''): array
{
    return array_filter(rows($data, $key), static fn($row) =>
        $row['id'] !== $exclude && $row['resource'] === $resource &&
        !in_array($row['status'], ['Cancelled', 'Expired', 'Rejected'], true) &&
        (empty($row['expires']) || $row['status'] !== 'Unpaid' || $row['expires'] >= time()) &&
        $row['start'] <= $end && ($row['end'] ?: $row['start']) >= $start &&
        ($time === '' || ($row['time'] ?? '') === $time)
    );
}

function peakOvernightBookings(array $active, string $start, string $end): int
{
    $changes = [$start => 0];
    foreach ($active as $row) {
        $arrival = max($row['start'], $start);
        $departure = min($row['end'], $end);
        if ($departure <= $arrival) continue;
        $changes[$arrival] = ($changes[$arrival] ?? 0) + 1;
        $changes[$departure] = ($changes[$departure] ?? 0) - 1;
    }
    ksort($changes);
    $peak = 0;
    $count = 0;
    foreach ($changes as $change) {
        $count += $change;
        $peak = max($peak, $count);
    }
    return $peak;
}

function slotAvailable(array $resource, string $time): bool
{
    if ($time === '' || !isset($resource['opens'], $resource['closes'])) return true;
    return $time >= $resource['opens'] && $time <= $resource['closes'];
}

function makeBooking(array $row, ?array $prior, array &$data, array $config): array
{
    $catalogue = $config['catalogue'];
    $source = reference($data, $catalogue, $row['resource']);
    $row['end'] = $row['end'] ?? '';
    check(slotAvailable($source, $row['time'] ?? ''), 'Choose a time during the displayed booking hours.');
    $start = $row['start'];
    $end = $row['end'] ?: $start;
    check($start >= date('Y-m-d') && $end >= $start, 'Choose a valid future booking period.');
    check(($source['date'] ?? $start) === $start, 'Choose the scheduled departure date.');
    if (!empty($config['nights'])) {
        check($end > $start, 'Check-out must be after arrival.');
    }
    if ($prior) {
        check(!in_array($prior['status'], ['Cancelled', 'Expired', 'Rejected'], true), 'This booking is closed.');
        bookingDeadline($prior, $config['notice'] ?? 0);
    }
    if (isset($config['locks'])) {
        foreach (rows($data, $config['locks']) as $lock) {
            check($lock['resource'] !== $row['resource'] || $lock['start'] !== $start || $lock['time'] !== ($row['time'] ?? ''), 'This hour is locked.');
        }
    }
    if (!empty($config['nights'])) {
        // A check-out date is available to the next guest.
        $end = date('Y-m-d', strtotime($end . ' -1 day'));
        $active = array_filter(rows($data, $config['key']), static fn($item) =>
            $item['id'] !== $row['id'] && $item['resource'] === $row['resource'] &&
            !in_array($item['status'], ['Cancelled', 'Rejected'], true) &&
            $item['start'] <= $end && $item['end'] > $start);
    } else {
        $active = bookingsInSlot($data, $config['key'], $source['id'], $start, $end, $row['time'] ?? '', $row['id']);
    }
    $capacity = (int) ($source['capacity'] ?? 1);
    if (isset($row['guests'])) check((int) $row['guests'] <= (int) ($source['guests'] ?? $capacity), 'The selected option cannot accommodate that many guests.');
    $confirmed = array_filter($active, static fn($item) => !in_array($item['status'], ['RAC', 'Waiting List'], true));
    $status = $config['status'] ?? 'Confirmed';
    if (isset($row['seat']) && $row['seat'] !== '') {
        check((int) $row['seat'] <= $capacity, 'Choose a seat number within the displayed capacity.');
        foreach ($confirmed as $item) check(($item['seat'] ?? '') !== $row['seat'], 'That seat is already booked.');
    }
    $occupied = !empty($config['nights'])
        ? peakOvernightBookings($confirmed, $start, $row['end'])
        : count($confirmed);
    if ($occupied >= $capacity) {
        check(!empty($config['queue']), 'No availability for the selected date or time.');
        $queued = count($active) - count($confirmed);
        $status = $queued < 2 ? 'RAC' : 'Waiting List';
        $row['seat'] = '';
    }
    $days = !empty($config['nights']) ? (int) (new DateTimeImmutable($start))->diff(new DateTimeImmutable($row['end']))->days : 1;
    $row['amount'] = round((float) ($source['price'] ?? 0) * $days, 2);
    $row['status'] = $status;
    $row['refund'] = 0;
    if (isset($row['payment'])) {
        $row['paid'] = $row['payment'] === 'Pay later' ? 0 : ($row['payment'] === 'Half deposit (demo)' ? round($row['amount'] / 2, 2) : $row['amount']);
        $row['status'] = $row['payment'] === 'Pay later' ? 'Unpaid' : $status;
        $row['expires'] = $row['status'] === 'Unpaid' ? ($prior['expires'] ?? (time() + 900)) : 0;
        $row['transaction'] = $row['paid'] > 0 ? newId('PAY') : '';
    }
    return $row;
}

function bookingDeadline(array $row, int $days): void
{
    if ($days) {
        check($row['start'] >= date('Y-m-d', strtotime("+$days days")), "Changes require at least $days days before arrival.");
    }
}

function cancelBooking(array $row, array &$data, array $config): void
{
    check(!in_array($row['status'], ['Cancelled', 'Expired', 'Completed', 'Rejected'], true), 'This booking cannot be cancelled.');
    bookingDeadline($row, $config['notice'] ?? 0);
    $percentage = $row['start'] > date('Y-m-d') ? ($config['refund'] ?? 80) : 50;
    $refund = round((float) ($row['paid'] ?? 0) * $percentage / 100, 2);
    $key = $config['key'];
    $data['records'][$key][$row['id']]['status'] = 'Cancelled';
    $data['records'][$key][$row['id']]['refund'] = $refund;
    $_SESSION['notice'] = 'Cancelled. Simulated refund: ₹' . number_format($refund, 2) . '.';
    if (!empty($config['queue']) && in_array($row['status'], ['Confirmed', 'RAC'], true)) {
        $queued = bookingsInSlot($data, $key, $row['resource'], $row['start'], $row['start'], '', $row['id']);
        if ($row['status'] === 'Confirmed') {
            foreach ($queued as $id => $candidate) {
                if ($candidate['status'] === 'RAC') {
                    $data['records'][$key][$id]['status'] = 'Confirmed';
                    $data['records'][$key][$id]['seat'] = $row['seat'];
                    break;
                }
            }
        }
        foreach ($queued as $id => $candidate) {
            if ($candidate['status'] === 'Waiting List') {
                $data['records'][$key][$id]['status'] = 'RAC';
                break;
            }
        }
    }
}

function showAvailability(array $data, string $catalogue, string $key, array $roles, ?array $user, bool $overnight): void
{
    $today = date('Y-m-d');
    $dates = array_filter(array_column(rows($data, $catalogue), 'date'), fn($date) => $date >= $today);
    sort($dates);
    $start = input('availability_date', $_GET) ?: ($dates[0] ?? $today);
    $end = input('availability_end', $_GET) ?: ($overnight ? date('Y-m-d', strtotime('+1 day', strtotime($start) ?: time())) : $start);
    $time = input('availability_time', $_GET);
    $route = input('route', $_GET);
    echo '<h3>Check availability</h3><form method="get" class="filters">';
    echo '<input type="hidden" name="section" value="' . h($catalogue) . '">';
    echo '<label>Date<input type="date" name="availability_date" value="' . h($start) . '" required></label>';
    if ($overnight) echo '<label>Check-out date<input type="date" name="availability_end" value="' . h($end) . '"></label>';
    else echo '<label>Time<input type="time" name="availability_time" value="' . h($time) . '"></label>';
    $label = match ($catalogue) {
        'buses', 'trains', 'flights' => 'Route, destination or class',
        'rooms', 'hotels', 'suites' => 'Room or destination',
        'stylists' => 'Parlour, stylist or service',
        'doctors' => 'Doctor, hospital or specialty',
        'vehicles' => 'Vehicle or pickup location',
        default => 'Name or location'
    };
    echo '<label>' . h($label) . '<input name="route" value="' . h($route) . '"></label>';
    if ($overnight && $end <= $start) {
        echo '<p>Choose a check-out date after arrival.</p></form>';
        return;
    }
    echo '<button>Check availability</button></form>';
    echo '<div class="table"><table><thead><tr><th>Option</th><th>Available</th><th>Booking</th></tr></thead><tbody>';
    $found = false;
    foreach (rows($data, $catalogue) as $row) {
        if (isset($row['date']) && $row['date'] !== $start) continue;
        if ($time !== '' && isset($row['time']) && $row['time'] !== $time) continue;
        if (!slotAvailable($row, $time)) continue;
        if ($route !== '' && stripos(implode(' ', array_filter($row, 'is_scalar')), $route) === false) continue;
        $found = true;
        $active = bookingsInSlot($data, $key, $row['id'], $start, $end, $time);
        if ($overnight) $active = array_filter($active, fn($item) => $item['end'] > $start && ($end <= $start || $item['start'] < $end));
        $capacity = (int) ($row['capacity'] ?? 1);
        $seats = range(1, max(1, $capacity));
        $count = 0;
        foreach ($active as $item) {
            if (in_array($item['status'], ['RAC', 'Waiting List'], true)) continue;
            $count++;
            if (!empty($item['seat'])) $seats = array_diff($seats, [(int) $item['seat']]);
        }
        if ($overnight) $count = peakOvernightBookings($active, $start, $end);
        foreach (rows($data, 'locks') as $lock) {
            if ($time !== '' && $lock['start'] === $start && $lock['time'] === $time && $lock['resource'] === $row['id']) $count = $capacity;
        }
        echo '<tr><td>' . h($row['name']) . '</td><td>' . max(0, $capacity - $count);
        if (!empty($row['numbered']) && $count < $capacity) echo ' · Seats ' . h(implode(', ', $seats));
        echo '</td><td>';
        if (allowed($roles, $user)) {
            $target = formLink($key, ['new' => ['resource' => $row['id'], 'start' => $start, 'end' => $end, 'time' => $time]]);
            echo '<a href="' . h($target) . '">Open booking form</a>';
        } elseif (!$user) {
            echo '<a href="?section=login">Sign in to book</a>';
        }
        echo '</td></tr>';
    }
    if (!$found) echo '<tr><td colspan="3">No options for this date. Check the schedules below for available dates.</td></tr>';
    echo '</tbody></table></div>';
}
