<?php
require 'vendor/autoload.php';

$config = require 'config.php';

\Stripe\Stripe::setApiKey($config['secret_key']);

if (!isset($_POST['product_id'])) {
    die('Product not selected');
}

$productId = $_POST['product_id'];

try {

    $product = \Stripe\Product::retrieve($productId);

    if (!$product->default_price) {
        die('No price attached to this product.');
    }

    $priceId = $product->default_price;


    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price' => $priceId,
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => 'http://localhost/BSIT3-A_Sinio/stripe-php-app/success.php',
        'cancel_url' => 'http://localhost/BSIT3-A_Sinio/stripe-php-app/cancel.php',
    ]);

    header("Location: " . $session->url);
    exit;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}