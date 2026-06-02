<?php

require_once 'config/midtrans.php';

$params = [
    "transaction_details" => [
        "order_id" => "ORDER-" . time(),
        "gross_amount" => 50000
    ],

    "customer_details" => [
        "first_name" => "Dapoy",
        "email" => "dapoy@gmail.com"
    ]
];

try {

    $transaction = \Midtrans\Snap::createTransaction($params);

    header("Location: " . $transaction->redirect_url);
    exit;
} catch (Exception $e) {

    echo $e->getMessage();
}
