<?php

function tollPayment(array &$data, array $user, string $reference, float $amount, string $method, string $name): void
{
    if ($method === 'Lab toll wallet (demo)') {
        $balance = (float) ($data['accounts'][$user['id']]['balance'] ?? 0);
        check($balance >= $amount, 'Top up the demo wallet before paying.');
        $data['accounts'][$user['id']]['balance'] = round($balance - $amount, 2);
    }
    $id = newId('PAY');
    $data['records']['payments'][$id] = compact('id','reference','amount','method','name') + ['owner'=>$user['id'],'created'=>date('Y-m-d H:i:s')];
}
