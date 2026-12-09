
<?php
session_start();

// Alleen ingelogde medewerkers hebben toegang
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (($_SESSION["role"] ?? "") != "medewerker") {
    die("Geen toegang tot deze pagina.");
}

require_once "config/database.php";

// Haal alle matchvoorstellen en reacties op
$stmt = $pdo->query(
    "SELECT matches.id, matches.status, matches.matchscore,
            lost_items.title AS lost_title,
            found_items.title AS found_title
     FROM matches
     JOIN lost_items ON matches.lost_item_id = lost_items.id
     JOIN found_items ON matches.found_item_id = found_items.id
     ORDER BY matches.id DESC"
);

$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Matchoverzicht - FindIt</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Matchoverzicht</h1>

    <?php if (empty($matches)): ?>
        <p>Er zijn nog geen matchvoorstellen.</p>
    <?php endif; ?>

    <?php foreach ($matches as $match): ?>

        <div>
            <h2>Match <?= (int)$match["id"] ?></h2>

            <p>Verloren voorwerp:
                <?= htmlspecialchars($match["lost_title"]) ?>
            </p>

            <p>Gevonden voorwerp:
                <?= htmlspecialchars($match["found_title"]) ?>
            </p>

            <p>Status:
                <strong>
                    <?= htmlspecialchars($match["status"]) ?>
                </strong>
            </p>

            <p>Matchscore:
                <?php if ($match["matchscore"] !== null): ?>
                    <?= (int)$match["matchscore"] ?>%
                <?php else: ?>
                    Niet berekend
                <?php endif; ?>
            </p>

            <hr>
        </div>

    <?php endforeach; ?>

    <p>
        <a href="dashboard.php">Terug naar dashboard</a>
    </p>

</body>
</html>
