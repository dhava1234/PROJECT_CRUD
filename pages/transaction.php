<?php
include 'config/koneksi.php';

/*
|--------------------------------------------------------------------------
| SEARCH & CATEGORY FILTER
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search']) ? $_GET['search'] : '';

$category = isset($_GET['category']) ? $_GET['category'] : 'All Menus';



/*
|--------------------------------------------------------------------------
| QUERY PRODUCT
|--------------------------------------------------------------------------
*/

$query = "
    SELECT 
        products.*,
        categories.category_name AS category_name
    FROM products
    LEFT JOIN categories
    ON products.category_id = categories.id
    WHERE 1
";


// SEARCH
if ($search != '') {

    $query .= " 
        AND products.product_name 
        LIKE '%$search%'
    ";
}


// CATEGORY
if ($category != 'All Menus') {

    $query .= "
        AND categories.category_name = '$category'
    ";
}


$query .= " ORDER BY products.id DESC";


$selectProducts = mysqli_query($koneksi, $query);

$products = mysqli_fetch_all($selectProducts, MYSQLI_ASSOC);



/*
|--------------------------------------------------------------------------
| AMBIL CATEGORY
|--------------------------------------------------------------------------
*/

$selectCategories = mysqli_query($koneksi, "
    SELECT * FROM categories
");

$categories = mysqli_fetch_all($selectCategories, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mini E-Commerce</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            height: 220px;
            object-fit: cover;
        }

        .cart-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            position: sticky;
            top: 20px;
        }

        .qty-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-box button {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-minus {
            background: red;
        }

        .btn-plus {
            background: green;
        }

        a {
            text-decoration: none;
        }

        .category-btn {
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            background: white;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .active-category {
            background: #0d6efd;
            color: white;
        }

        .search-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
        }
    </style>

</head>

<body>

    <div class="container mt-5">

        <!-- SEARCH -->
        <div class="search-box shadow-sm mb-4">

            <form method="GET">

                <div class="row">

                    <div class="col-md-10">

                        <input type="text" name="search" class="form-control" placeholder="Cari makanan atau minuman..."
                            value="<?= $search; ?>">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100">
                            Search
                        </button>

                    </div>

                </div>

            </form>

        </div>



        <!-- CATEGORY -->
        <div class="mb-4">

            <!-- ALL MENU -->
            <a href="?page=transaction&category=All Menus">

                <button class="category-btn <?= ($category == 'All Menus') ? 'active-category' : ''; ?>">

                    All Menus

                </button>

            </a>


            <!-- LOOP CATEGORY -->
            <?php foreach ($categories as $cat) : ?>

                <a href="?page=transaction&category=<?= $cat['category_name']; ?>">

                    <button class="category-btn <?= ($category == $cat['category_name']) ? 'active-category' : ''; ?>">

                        <?= $cat['category_name']; ?>

                    </button>

                </a>

            <?php endforeach; ?>

        </div>



        <div class="row">

            <!-- PRODUCT -->
            <div class="col-md-8">

                <div class="row">

                    <?php if (count($products) > 0) : ?>

                        <?php foreach ($products as $product) : ?>

                            <div class="col-md-4 mb-4">

                                <div class="card product-card shadow-sm h-100">

                                    <!-- IMAGE -->
                                    <img src="assets/uploads/<?= $product['products_image']; ?>" class="card-img-top" alt="">

                                    <div class="card-body d-flex flex-column">

                                        <!-- CATEGORY -->
                                        <small class="text-primary mb-2">

                                            <?= $product['category_name']; ?>

                                        </small>

                                        <!-- PRODUCT NAME -->
                                        <h5>

                                            <?= $product['product_name']; ?>

                                        </h5>

                                        <!-- DESCRIPTION -->
                                        <p class="text-muted">

                                            <?= $product['description']; ?>

                                        </p>

                                        <!-- PRICE -->
                                        <h5 class="fw-bold mb-3">

                                            Rp. <?= number_format($product['price']); ?>

                                        </h5>

                                        <!-- BUTTON -->
                                        <button class="btn btn-primary btn-add-cart mt-auto" data-id="<?= $product['id']; ?>"
                                            data-name="<?= $product['product_name']; ?>" data-price="<?= $product['price']; ?>">

                                            Tambahkan Ke Keranjang

                                        </button>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <div class="col-md-12">

                            <div class="alert alert-danger">

                                Product tidak ditemukan

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </div>



            <!-- CART -->
            <div class="col-md-4">

                <div class="cart-box shadow">

                    <h4 class="mb-4">
                        Keranjang Belanja
                    </h4>

                    <table class="table">

                        <thead>

                            <tr>
                                <th>Produk</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody id="cart-list">

                        </tbody>

                    </table>

                    <hr>

                    <h6 class="mb-2">
                        Tax 10% :
                        Rp. <span id="tax-price">0</span>
                    </h6>

                    <h5>
                        Total Bayar :
                        Rp. <span id="total-price">0</span>
                    </h5>

                    <button class="btn btn-success w-100 mt-3" id="checkout-btn">

                        Checkout & Bayar

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- MODAL PEMBAYARAN -->
    <div class="modal fade" id="paymentModal" tabindex="-1">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Pembayaran QRIS
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body text-center">

                    <h5 class="mb-3">
                        Scan QRIS
                    </h5>

                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=Pembayaran-Berhasil" alt=""
                        class="img-fluid">

                    <hr>

                    <table class="table text-start">

                        <tr>
                            <td>Subtotal</td>
                            <td>
                                Rp. <span id="subtotal-bill">0</span>
                            </td>
                        </tr>

                        <tr>
                            <td>Tax 10%</td>
                            <td>
                                Rp. <span id="tax-bill">0</span>
                            </td>
                        </tr>

                        <tr>
                            <td>Discount</td>
                            <td>
                                Rp. <span id="discount-bill">0</span>
                            </td>
                        </tr>

                        <tr class="fw-bold">
                            <td>Total Bill</td>
                            <td>
                                Rp. <span id="payment-total">0</span>
                            </td>
                        </tr>

                    </table>

                    <button class="btn btn-success w-100 mt-3" onclick="finishPayment()">

                        Sudah Bayar

                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    <script>
        let cart = [];



        // TAMBAH KE KERANJANG
        document.querySelectorAll('.btn-add-cart').forEach((button) => {

            button.addEventListener('click', function() {

                let id = this.getAttribute('data-id');

                let name = this.getAttribute('data-name');

                let price = parseInt(
                    this.getAttribute('data-price')
                );



                let existingProduct = cart.find(item => item.id == id);



                if (existingProduct) {

                    existingProduct.qty += 1;

                } else {

                    cart.push({
                        id: id,
                        name: name,
                        price: price,
                        qty: 1
                    });

                }

                renderCart();

            });

        });




        // RENDER CART
        function renderCart() {

            let cartList = document.getElementById('cart-list');

            cartList.innerHTML = '';

            let subtotal = 0;



            cart.forEach((item, index) => {

                let itemSubtotal = item.price * item.qty;

                subtotal += itemSubtotal;



                cartList.innerHTML += `

                    <tr>

                        <td>

                            <b>${item.name}</b>

                            <div class="qty-box mt-2">

                                <button 
                                    class="btn-minus"
                                    onclick="minusQty(${index})"
                                >
                                    -
                                </button>

                                <span>${item.qty}</span>

                                <button 
                                    class="btn-plus"
                                    onclick="plusQty(${index})"
                                >
                                    +
                                </button>

                            </div>

                        </td>

                        <td>
                            Rp. ${itemSubtotal.toLocaleString()}
                        </td>

                    </tr>

                `;

            });



            // TAX 10%
            let tax = subtotal * 0.10;



            // DISCOUNT
            let discount = 0;

            if (subtotal >= 100000) {

                discount = 10000;

            }



            // GRAND TOTAL
            let grandTotal = subtotal + tax - discount;



            // TAMPILKAN TAX
            document.getElementById('tax-price')
                .innerHTML = tax.toLocaleString();



            // TAMPILKAN TOTAL
            document.getElementById('total-price')
                .innerHTML = grandTotal.toLocaleString();

        }




        // TAMBAH QTY
        function plusQty(index) {

            cart[index].qty += 1;

            renderCart();

        }




        // KURANG QTY
        function minusQty(index) {

            if (cart[index].qty > 1) {

                cart[index].qty -= 1;

            } else {

                cart.splice(index, 1);

            }

            renderCart();

        }




        // CHECKOUT QRIS
        // CHECKOUT
        // CHECKOUT QRIS
        // CHECKOUT QRIS
        document.getElementById('checkout-btn').addEventListener('click', function() {

            if (cart.length === 0) {
                alert('Keranjang masih kosong');
                return;
            }

            let subtotal = 0;

            cart.forEach(item => {
                subtotal += item.price * item.qty;
            });

            let tax = subtotal * 0.10;

            let discount = 0;

            if (subtotal >= 100000) {
                discount = 10000;
            }

            let grandTotal = Math.round(subtotal + tax - discount);

            console.log("Grand Total:", grandTotal);

            fetch('config/create-payment.php', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },

                    body: 'total=' + grandTotal

                })

                .then(response => response.json())

                .then(data => {

                    console.log("Response Midtrans:", data);

                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    if (!data.token) {
                        alert('Token Midtrans tidak ditemukan');
                        return;
                    }

                    snap.pay(data.token, {

                        onSuccess: function(result) {

                            alert('Pembayaran berhasil');

                            cart = [];
                            renderCart();

                            console.log(result);

                            window.location.href =
                                'invoice.php?order_id=' + result.order_id;
                        },

                        onPending: function(result) {

                            alert('Menunggu pembayaran');

                            console.log(result);
                        },

                        onError: function(result) {

                            alert('Pembayaran gagal');

                            console.log(result);
                        },

                        onClose: function() {

                            alert('Popup pembayaran ditutup');
                        }
                    });

                })

                .catch(error => {

                    console.error(error);

                    alert('Terjadi kesalahan saat membuat transaksi');
                });

        });
        // SELESAI BAYAR
        function finishPayment() {

            alert('Pembayaran berhasil');



            // RESET CART
            cart = [];

            renderCart();



            // TUTUP MODAL
            let modal = bootstrap.Modal.getInstance(
                document.getElementById('paymentModal')
            );

            modal.hide();

        }
    </script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-I2BRQImbPYTCYZ1X">
    </script>

</body>

</html>