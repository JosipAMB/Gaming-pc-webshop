<?php
session_start();
include 'db.php';

$items = [];
$totaal = 0.0;
if (!empty($_SESSION['configuratie'])) {
    foreach ($_SESSION['configuratie'] as $cat => $name) {
        $items[] = ['category'=>$cat,'name'=>$name,'price'=>0]; // geen prijs in prebuild mapping
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main id="main">
    <h1>Checkout</h1>

    <?php if (!empty($items)): ?>
        <div id="checkout_grid">
            <?php foreach ($items as $i): ?>
                <div class="checkout_item">
                    <h3><?php echo htmlspecialchars($i['name']); ?></h3>
                    <p><?php echo htmlspecialchars($i['category']); ?></p>
                    <?php if(isset($i['price'])): ?>
                        <div class="price">€ <?php echo number_format($i['price'],2,',','.'); ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Geen onderdelen geselecteerd</p>
    <?php endif; ?>

    <hr>
    <p class="total"><strong>Totaal: € <?php echo number_format($totaal,2,',','.'); ?></strong></p>
    <button id="orderbtn">Bestellen</button>
</main>
</body>
</html>

