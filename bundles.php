<?php
$toppings = [
    ["name" => "Roasted Almonds", "category" => "Crunchy", "price" => 25],
    ["name" => "Warm Hot Fudge", "category" => "Sauce", "price" => 30],
    ["name" => "Crushed Oreo Crumbs", "category" => "Crunchy", "price" => 25],
    ["name" => "Fresh Mango Cubes", "category" => "Fruit", "price" => 35],
    ["name" => "Salted Caramel Drizzle", "category" => "Sauce", "price" => 30],
    ["name" => "Mini Marshmallows", "category" => "Sweet", "price" => 20]
];

$pintPrice = 340;
?>

<?php require 'header.php'; ?>

<main>
    <h1>Party Packs & Toppings</h1>
    <p class="subtitle">Build your custom sundae or order take-home pints with automatic group discounts.</p>

    <table class="stock-table">
        <thead>
            <tr>
                <th>Party Pack Size</th>
                <th>Serving Estimate</th>
                <th>Discount Tier</th>
                <th>Subtotal</th>
                <th>Total After Discount</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($pints = 1; $pints <= 6; $pints++): ?>
                <?php
                    $subtotal = $pintPrice * $pints;
                    $servings = $pints * 3;

                    if ($pints >= 5) {
                        $discountRate = 0.15;
                        $tierLabel = "15% Party Deal";
                    } elseif ($pints >= 3) {
                        $discountRate = 0.10;
                        $tierLabel = "10% Family Pack";
                    } else {
                        $discountRate = 0;
                        $tierLabel = "Regular Price";
                    }

                    $finalAmount = $subtotal - ($subtotal * $discountRate);
                ?>
                <tr>
                    <td><?php echo $pints; ?> <?php echo ($pints == 1) ? "Pint" : "Pints"; ?></td>
                    <td>Good for ~<?php echo $servings; ?> people</td>
                    <td><?php echo $tierLabel; ?></td>
                    <td>Php<?php echo number_format($subtotal, 2); ?></td>
                    <td><strong>Php<?php echo number_format($finalAmount, 2); ?></strong></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <div class="bundle-section">
        <h1>Sundae Toppings & Add-Ons</h1>
        <p class="subtitle">Customize any cup, cone, or party pint with fresh toppings.</p>

        <div class="menu">
            <?php foreach ($toppings as $topping): ?>
                <div class="item">
                    <h2><?php echo $topping["name"]; ?></h2>
                    <p>Category: <?php echo $topping["category"]; ?></p>
                    <span>+Php<?php echo number_format($topping["price"], 2); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>