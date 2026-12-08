<?php
declare(strict_types=1);

$swirledScoopsStock = [
    "Classic Vanilla Bean"      => ["price" => 95.00,  "stock" => 24],
    "Dark Belgian Chocolate"    => ["price" => 110.00, "stock" => 8],
    "Strawberry Cheesecake"     => ["price" => 125.00, "stock" => 15],
    "Matcha Green Tea"          => ["price" => 130.00, "stock" => 6],
    "Salted Caramel Swirl"      => ["price" => 120.00, "stock" => 18],
    "Ube Macapuno"              => ["price" => 135.00, "stock" => 9],
    "Toasted Waffle Cone Pack"  => ["price" => 45.00,  "stock" => 30]
];

$taxRate = 12;

function get_reorder_message(int $stock): string
{
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $quantity): float
{
    return $price * $quantity;
}

function get_tax_due(float $price, int $quantity, int $tax = 0): float
{
    return ($price * $quantity) * ($tax / 100);
}
?>

<?php require 'header.php'; ?>

<main>
    <h1>Stock Control &amp; Inventory</h1>
    <p class="subtitle">Live tub stock levels, reorder alerts, total inventory value, and estimated VAT for Swirled Scoops by Syzygy.</p>

    <table class="stock-table">
        <thead>
            <tr>
                <th>Product / Flavor</th>
                <th>Stock</th>
                <th>Re-order</th>
                <th>Total Value</th>
                <th>Tax Due (<?php echo $taxRate; ?>%)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($swirledScoopsStock as $product_name => $data): ?>
                <tr>
                    <td><?php echo $product_name; ?></td>
                    <td><?php echo $data["stock"]; ?></td>
                    <td><?php echo get_reorder_message($data["stock"]); ?></td>
                    <td>Php <?php echo number_format(get_total_value($data["price"], $data["stock"]), 2); ?></td>
                    <td>Php <?php echo number_format(get_tax_due($data["price"], $data["stock"], $taxRate), 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include 'footer.php'; ?>