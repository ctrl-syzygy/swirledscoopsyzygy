<?php
$flavors = [
    [
        "name" => "Classic Vanilla Bean",
        "description" => "Rich Madagascar vanilla folded into velvety sweet cream.",
        "price" => 95,
        "tag" => "Classic"
    ],
    [
        "name" => "Dark Belgian Chocolate",
        "description" => "Decadent, deeply rich dark cocoa ice cream.",
        "price" => 110,
        "tag" => "Best Seller"
    ],
    [
        "name" => "Strawberry Cheesecake",
        "description" => "Sweet strawberry swirls with buttery graham cracker crumbles.",
        "price" => 125,
        "tag" => "Seasonal"
    ],
    [
        "name" => "Matcha Green Tea",
        "description" => "Earthy ceremonial-grade Uji matcha blended with creamy milk.",
        "price" => 130,
        "tag" => "Chef Pick"
    ],
    [
        "name" => "Salted Caramel Swirl",
        "description" => "Sweet cream ice cream ribboned with house-made salted caramel.",
        "price" => 120,
        "tag" => "Best Seller"
    ],
    [
        "name" => "Ube Macapuno",
        "description" => "Creamy Filipino purple yam loaded with tender coconut strings.",
        "price" => 135,
        "tag" => "Local Favorite"
    ]
];

$baseScoopPrice = 95;
$discountPerExtraScoop = 10;
?>

<?php require 'header.php'; ?>

<main>
    <h1>Ice Cream Menu</h1>
    <p class="subtitle">Pick a scoop of your favorite handcrafted flavor.</p>

    <div class="menu">
        <?php foreach ($flavors as $flavor): ?>
            <div class="item">
                <h2><?php echo $flavor["name"]; ?></h2>
                <p><?php echo $flavor["description"]; ?></p>

                <?php if ($flavor["tag"] == "Best Seller"): ?>
                    <span>Php<?php echo number_format($flavor["price"], 2); ?> &bull; Best Seller</span>
                <?php elseif ($flavor["tag"] == "Seasonal"): ?>
                    <span>Php<?php echo number_format($flavor["price"], 2); ?> &bull; Seasonal</span>
                <?php else: ?>
                    <span>Php<?php echo number_format($flavor["price"], 2); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bundle-section">
        <h1>Scoop Bundle Pricing</h1>
        <p class="subtitle">Save Php10 per additional scoop when ordering multiple scoops in one cup.</p>

        <table class="stock-table">
            <thead>
                <tr>
                    <th>Bundle Size</th>
                    <th>Regular Price</th>
                    <th>Bundle Discount</th>
                    <th>Final Price</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($scoops = 1; $scoops <= 4; $scoops++): ?>
                    <?php
                        $regularPrice = $baseScoopPrice * $scoops;
                        $discount = ($scoops - 1) * $discountPerExtraScoop;
                        $finalPrice = $regularPrice - $discount;
                    ?>
                    <tr>
                        <td><?php echo $scoops; ?> <?php echo ($scoops == 1) ? "Scoop" : "Scoops"; ?></td>
                        <td>Php<?php echo number_format($regularPrice, 2); ?></td>
                        <td>Php<?php echo number_format($discount, 2); ?></td>
                        <td><strong>Php<?php echo number_format($finalPrice, 2); ?></strong></td>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'footer.php'; ?>