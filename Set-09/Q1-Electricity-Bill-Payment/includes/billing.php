<?php

function billFine(array $bill, ?string $on = null): int
{
    $date = $bill['paid_on'] ?: ($on ?? date('Y-m-d'));
    return max(0, (int) (new DateTimeImmutable($bill['due']))->diff(new DateTimeImmutable($date))->format('%r%a')) * 10;
}

function billPaid(array $data, string $bill): float
{
    $matching = array_filter(rows($data,'payments'),fn($row) => $row['bill'] === $bill);
    return round(array_sum(array_column($matching,'amount')), 2);
}

function payBill(array &$data, array $user, array $bill, array $form, bool $partial): void
{
    $balance = round($bill['charge'] + billFine($bill) - billPaid($data,$bill['id']), 2);
    check($balance > 0, 'This bill is fully paid.');
    $amount = $partial && !empty($form['amount']) ? round((float) $form['amount'],2) : $balance;
    check($amount > 0 && $amount <= $balance, 'Enter an amount up to the remaining balance.');
    $receipt = newId('PAY');
    $data['records']['payments'][$receipt] = [
        'id'=>$receipt,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'status'=>'Paid',
        'bill'=>$bill['id'],'amount'=>$amount,'method'=>$form['method'],'fine'=>billFine($bill)
    ];
    if ($amount === $balance) {
        $data['records']['bills'][$bill['id']]['paid_on'] = date('Y-m-d');
        $data['records']['bills'][$bill['id']]['status'] = 'Paid';
    }
    $_SESSION['notice'] = 'Simulated payment saved. Receipt: ' . $receipt . '.';
}

function billSummary(array $data, array $user): void
{
    echo '<div class="table"><table><thead><tr><th>Bill</th><th>Last payment date</th><th>Charge (₹)</th><th>Fine (₹)</th><th>Paid (₹)</th><th>Outstanding (₹)</th></tr></thead><tbody>';
    $count = 0;
    foreach (array_reverse(rows($data,'bills')) as $bill) {
        if ($user['role'] !== 'Admin' && $bill['account'] !== $user['id']) continue;
        $fine = billFine($bill);
        $paid = billPaid($data,$bill['id']);
        $due = max(0,round($bill['charge'] + $fine - $paid,2));
        echo '<tr><td>' . h($bill['id']) . '</td><td>' . h($bill['due']) . '</td>';
        foreach ([$bill['charge'],$fine,$paid,$due] as $value) echo '<td>' . h(number_format((float) $value,2)) . '</td>';
        echo '</tr>';
        $count++;
    }
    if (!$count) echo '<tr><td colspan="6">No bills assigned.</td></tr>';
    echo '</tbody></table></div>';
}
