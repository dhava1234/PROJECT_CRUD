<?php

require_once 'config/koneksi.php';

if (!isset($_GET['order_id'])) {
    die("Order ID tidak ditemukan");
}

$order_id = $_GET['order_id'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM transaksi
    WHERE order_id='$order_id'"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data transaksi tidak ditemukan");
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Invoice Pembayaran</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }

        .invoice {

            max-width: 700px;
            background: white;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table td {

            padding: 12px;
            border: 1px solid #ddd;
        }

        .btn {

            margin-top: 20px;
            padding: 10px 20px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>

</head>

<body>

    <div class="invoice">

        <h2>STRUK PEMBAYARAN</h2>

        <table>

            <tr>
                <td>Order ID</td>
                <td><?= $data['order_id']; ?></td>
            </tr>

            <tr>
                <td>Nama Customer</td>
                <td><?= $data['nama_customer']; ?></td>
            </tr>

            <tr>
                <td>Total Pembayaran</td>
                <td>Rp <?= number_format($data['total']); ?></td>
            </tr>

            <tr>
                <td>Status Pembayaran</td>
                <td><?= $data['status_pembayaran']; ?></td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td><?= $data['created_at']; ?></td>
            </tr>

        </table>

        <button class="btn" onclick="window.print()">
            Print Struk
        </button>

    </div>

</body>

</html>