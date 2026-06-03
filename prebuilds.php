<?php
session_start();
include 'db.php';

$prebuilds = [];
try {
    $stmt = $db->prepare('SELECT * FROM prebuilds ORDER BY id');
    $stmt->execute();
    $prebuilds = $stmt->fetchAll();
} catch (PDOException $e) {
    $prebuilds = [];
}

// Kies prebuild knop
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prebuild_id'])) {
    $prebuild_id = (int) $_POST['prebuild_id'];
    // Haal onderdelen van prebuild op
    $stmt = $db->prepare('SELECT * FROM prebuilds WHERE id=?');
    $stmt->execute([$prebuild_id]);
    $pb = $stmt->fetch();
    if ($pb) {
        // Opslaan in session
        $_SESSION['configuratie'] = [
            'case' => $pb['name'].' - Case', // voorbeeld mapping
            'cpu' => $pb['cpu'],
            'gpu' => $pb['gpu'],
            'ram' => $pb['ram'],
            'storage' => $pb['storage'],
            'other' => $pb['description']
        ];
        header('Location: checkout.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Prebuilds</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main id="main">
    <h1>Prebuilds</h1>

    <?php if (!empty($prebuilds)): ?>
        <div id="prebuilds_grid">
            <?php foreach ($prebuilds as $p): ?>
                <div class="prebuild_item">
                    <h3><?php echo htmlspecialchars($p['name']); ?> — € <?php echo number_format($p['price'],2,',','.'); ?></h3>
                    <p><?php echo htmlspecialchars($p['description']); ?></p>
                    <ul>
                        <li>CPU: <?php echo htmlspecialchars($p['cpu']); ?></li>
                        <li>GPU: <?php echo htmlspecialchars($p['gpu']); ?></li>
                        <li>RAM: <?php echo htmlspecialchars($p['ram']); ?></li>
                        <li>Storage: <?php echo htmlspecialchars($p['storage']); ?></li>
                    </ul>
                    <form method="post">
                        <input type="hidden" name="prebuild_id" value="<?php echo (int)$p['id']; ?>">
                        <button type="submit">Kies deze prebuild</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Geen prebuilds beschikbaar.</p>
    <?php endif; ?>
</main>
</body>
</html>
