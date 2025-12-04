<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watch Store Inventory</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'header.php'; ?>

<?php
$tax_rate = 12;

$watchStore = [
    "Seiko SARB" => ["price" => 15000, "stock" => 15],
    "Rolex Submariner" => ["price" => 450000, "stock" => 5],
    "Casio G-Shock" => ["price" => 5000, "stock" => 25],
    "Omega Speedmaster" => ["price" => 320000, "stock" => 8],
    "Citizen Eco-Drive" => ["price" => 12000, "stock" => 30],
    "Audemars Piguet Royal Oak" => ["price" => 1600000, "stock" => 3],
    "Tissot PRX" => ["price" => 25000, "stock" => 12]
];

function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $qty): float {
    return $price * $qty;
}

function get_tax_due(float $price, int $qty, int $rate = 0): float {
    return ($price * $qty) * ($rate / 100);
}
?>

<div class="container">
    <h2>Inventory Table</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Product</th>
            <th>Stock</th>
            <th>Reorder</th>
            <th>Total Value (Php)</th>
            <th>Tax Due (Php)</th>
        </tr>

        <?php foreach ($watchStore as $product_name => $data): ?>
            <tr>
                <td><?= $product_name ?></td>
                <td><?= $data["stock"] ?></td>
                <td><?= get_reorder_message($data["stock"]) ?></td>
                <td><?= number_format(get_total_value($data["price"], $data["stock"]), 2) ?></td>
                <td><?= number_format(get_tax_due($data["price"], $data["stock"], $tax_rate), 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
