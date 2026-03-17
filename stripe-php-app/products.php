<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';

$config = require 'config.php';

\Stripe\Stripe::setApiKey($config['secret_key']);

try {
    $products = \Stripe\Product::all([
        'limit' => 10,
        'expand' => ['data.default_price']
    ]);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Stripe Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f8ff;
            --surface: #ffffff;
            --ink: #132238;
            --muted: #54657d;
            --accent: #0ea5a3;
            --accent-2: #ff7f50;
            --ring: rgba(14, 165, 163, 0.2);
            --shadow: 0 18px 40px rgba(19, 34, 56, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 20% 5%, #c8f7f4 0%, transparent 33%),
                radial-gradient(circle at 95% 20%, #ffd9c8 0%, transparent 32%),
                linear-gradient(170deg, #edf6ff 0%, #f5fbff 45%, #fff6f1 100%);
        }

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 20px 50px;
        }

        .hero {
            text-align: center;
            margin-bottom: 28px;
            animation: slideIn 0.6s ease-out;
        }

        h1 {
            margin: 0;
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.9rem, 2.7vw, 2.6rem);
            letter-spacing: 0.02em;
            color: #0d3045;
            text-shadow: 0 8px 24px rgba(35, 116, 165, 0.16);
        }

        .subtitle {
            margin: 10px auto 0;
            max-width: 650px;
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.5;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
            gap: 20px;
        }

        .card {
            background: linear-gradient(180deg, #ffffff 0%, #fafeff 100%);
            border: 1px solid #d9e8f3;
            padding: 14px;
            border-radius: 18px;
            box-shadow: var(--shadow);
            text-align: left;
            overflow: hidden;
            position: relative;
            transform: translateY(18px);
            opacity: 0;
            animation: reveal 0.55s ease-out forwards;
        }

        .card::before {
            content: '';
            position: absolute;
            inset: -80px -50px auto auto;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(14, 165, 163, 0.16), transparent 62%);
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-6px);
            transition: transform 0.25s ease;
        }

        .card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #ddeaf6;
            background: #eef4fb;
        }

        .card h3 {
            margin: 12px 0 8px;
            font-family: 'Sora', sans-serif;
            font-size: 1.2rem;
            line-height: 1.25;
            color: #12334a;
        }

        .card p {
            min-height: 45px;
            margin: 0 0 13px;
            color: #5d6e85;
            line-height: 1.4;
            font-size: 0.96rem;
        }

        .price {
            display: inline-block;
            font-weight: 800;
            color: #044f4f;
            background: linear-gradient(90deg, #ccfbf1 0%, #dcf7ff 100%);
            border: 1px solid #9be4dd;
            border-radius: 999px;
            padding: 7px 13px;
            margin-bottom: 12px;
            letter-spacing: 0.02em;
        }

        button {
            width: 100%;
            padding: 11px 12px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.96rem;
            letter-spacing: 0.02em;
            background: linear-gradient(135deg, var(--accent) 0%, #1ab3c5 100%);
            color: white;
            border: none;
            border-radius: 11px;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(14, 165, 163, 0.28);
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            filter: brightness(0.96);
        }

        .fallback-img {
            width: 100%;
            height: 170px;
            border-radius: 12px;
            border: 1px solid #ddeaf6;
            background: linear-gradient(150deg, #e7f2ff 0%, #fbe5d8 100%);
            display: grid;
            place-items: center;
            color: #48627b;
            font-weight: 700;
        }

        .empty {
            grid-column: 1 / -1;
            text-align: center;
            background: var(--surface);
            border: 1px dashed #afc4d7;
            border-radius: 14px;
            padding: 24px;
            color: #5d6e85;
        }

        @keyframes reveal {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 560px) {
            .page {
                padding: 20px 14px 34px;
            }

            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<main class="page">
    <section class="hero">
        <h1>My Stripe Store</h1>
        <p class="subtitle">Curated picks with instant checkout. Fresh look, smooth flow, and secure payment powered by Stripe.</p>
    </section>

<div class="container">

<?php if (empty($products->data)): ?>
    <p class="empty">No products found in Stripe.</p>
<?php else: ?>
    <?php foreach ($products->data as $product): ?>

        <div class="card">

            <?php if (!empty($product->images)): ?>
                <img src="<?= $product->images[0]; ?>" alt="Product Image">
            <?php else: ?>
                <div class="fallback-img">No Preview</div>
            <?php endif; ?>

            <h3><?= htmlspecialchars($product->name); ?></h3>

            <p><?= htmlspecialchars($product->description ?? 'No description'); ?></p>

            <?php
                $price = $product->default_price;
                if ($price && isset($price->unit_amount)) {
                    $amount = number_format($price->unit_amount / 100, 2);
                    echo "<div class='price'>$ {$amount}</div>";
                } else {
                    echo "<div class='price'>No price</div>";
                }
            ?>

            <form action="checkout.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                <button type="submit">Buy Now</button>
            </form>

        </div>

    <?php endforeach; ?>
<?php endif; ?>

</div>
</main>

</body>
</html>