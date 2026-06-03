<?php
session_start();
include 'db.php';

function safe_id($str) {
    return 'options_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $str);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['part_id']) && isset($_POST['category'])) {
    $part_id = (int) $_POST['part_id'];
    $category = trim($_POST['category']);
    if ($part_id > 0 && $category !== '') {
        $_SESSION['configuratie'][$category] = $part_id;
    }
    header('Location: configurator.php#' . safe_id($category));
    exit;
}

$stmt = $db->prepare('SELECT * FROM parts ORDER BY category, name');
$stmt->execute();
$parts = $stmt->fetchAll();

$categories = [];
foreach ($parts as $p) {
    $categories[$p['category']][] = $p;
}

$gekozen_parts = [];
$totaal = 0.0;
if (!empty($_SESSION['configuratie'])) {
    $ids = array_values($_SESSION['configuratie']);
    if (!empty($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $q = $db->prepare("SELECT * FROM parts WHERE id IN ($placeholders)");
        $q->execute($ids);
        $selected = $q->fetchAll();
        $map = [];
        foreach ($selected as $s) $map[$s['id']] = $s;
        foreach ($_SESSION['configuratie'] as $cat => $id) {
            if (isset($map[$id])) {
                $gekozen_parts[$cat] = $map[$id];
                $totaal += (float)$map[$id]['price'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Configurator</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main id="main">
    <h1>PC Configurator</h1>

    <section id="leftcolumn">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat => $list): ?>
                <a href="#<?php echo safe_id($cat); ?>">
                    <button><?php echo htmlspecialchars($cat); ?></button>
                </a>
                <div id="<?php echo safe_id($cat); ?>">
                    <?php foreach ($list as $part): ?>
                        <form method="post">
                            <input type="hidden" name="part_id" value="<?php echo (int)$part['id']; ?>">
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($cat); ?>">
                            <button type="submit">
                                <?php echo htmlspecialchars($part['name']); ?> — <?php echo htmlspecialchars($part['brand']); ?>
                                <span style="float:right">€ <?php echo number_format($part['price'],2,',','.'); ?></span>
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Geen onderdelen gevonden.</p>
        <?php endif; ?>
    </section>

    <aside id="overview">
        <h2>Gekozen onderdelen</h2>
        <?php if (!empty($gekozen_parts)): ?>
            <?php foreach ($gekozen_parts as $cat => $p): ?>
                <div id="selected_item">
                    <strong><?php echo htmlspecialchars($cat); ?>:</strong><br>
                    <?php echo htmlspecialchars($p['name']); ?> — € <?php echo number_format($p['price'],2,',','.'); ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nog geen onderdelen gekozen.</p>
        <?php endif; ?>

        <hr>
        <p><strong>Totaal: € <?php echo number_format($totaal,2,',','.'); ?></strong></p>
        <a href="checkout.php"><button id="overzicht_btn">Verder naar checkout</button></a>
    </aside>
</main>
</body>
</html>
