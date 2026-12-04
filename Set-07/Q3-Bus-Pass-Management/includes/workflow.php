<?php

function passFee(array $pass, array $route, int $months): float
{
    return $pass['type'] === 'Government school student' ? 0 : round((float) $route['monthly'] * $months, 2);
}

function passPayment(array &$data, array $pass, float $amount, string $method): void
{
    $id = newId('PAY');
    $data['records']['payments'][$id] = [
        'id'=>$id,'owner'=>$pass['owner'],'created'=>date('Y-m-d H:i:s'),
        'pass'=>$pass['id'],'amount'=>$amount,'method'=>$method
    ];
}
