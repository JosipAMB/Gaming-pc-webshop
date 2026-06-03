<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<main id="main_contact">
    <h1>Contact</h1>
    <p>Stuur ons een bericht via onderstaand formulier.</p>

    <form method="post" action="mailto:info@example.com" id="contactform">
        <label for="naam">Naam</label>
        <input type="text" id="naam" name="naam" placeholder="Uw naam" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Uw email" required>

        <label for="bericht">Bericht</label>
        <textarea id="bericht" name="bericht" rows="6" placeholder="Uw bericht" required></textarea>

        <button type="submit">Verstuur</button>
    </form>
</main>
</body>
</html>
