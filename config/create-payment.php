<?php

require_once 'midtrans.php';
require_once 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_POST['total'])) {

    echo json_encode([
        'error' => 'Total tidak ditemukan'
    ]);
    exit;
}

$total = (int) $_POST['total'];

$order_id = 'ORDER-' . time();

$nama_customer = 'Dapoy';

$params = [

    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => $total
    ],

    'customer_details' => [
        'first_name' => $nama_customer,
        'email' => 'customer@gmail.com'
    ]
];

mysqli_query(
    $koneksi,
    "INSERT INTO transaksi
    (order_id, nama_customer, total, status_pembayaran)

    VALUES
    ('$order_id', '$nama_customer', '$total', 'pending')"
);

try {

    $snapToken = \Midtrans\Snap::getSnapToken($params);

    echo json_encode([
        'token' => $snapToken
    ]);
} catch (Exception $e) {

    echo json_encode([
        'error' => $e->getMessage()
    ]);
}