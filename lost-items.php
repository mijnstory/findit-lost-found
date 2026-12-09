
<?php
// Start de sessie
session_start();

// Controleer of de gebruiker is ingelogd
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Haal de databaseverbinding op
require_once "config/database.php";

// Haal alleen verliesmeldingen op van de ingelogde gebruiker
$stmt = $pdo->prepare(
    "SELECT * FROM lost_items
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$_SESSION["user_id"]]);
$lostItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Haal matchvoorstellen op van de ingelogde gebruiker
$stmt = $pdo->prepare(
    "SELECT matches.id, matches.lost_item_id,
            matches.status, found_items.title AS found_title
     FROM matches
     JOIN lost_items
         ON matches.lost_item_id = lost_items.id
     JOIN found_items
         ON matches.found_item_id = found_items.id
     WHERE lost_items.user_id = ?
     ORDER BY matches.created_at DESC"
);

$stmt->execute([$_SESSION["user_id"]]);
$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Mijn verliesmeldingen - FindIt</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Mijn verliesmeldingen</h1>

    <?php if (count($lostItems) == 0): ?>

        <p>Je hebt nog geen verliesmeldingen.</p>

    <?php else: ?>

        <!-- Toon alle verliesmeldingen -->
        <?php foreach ($lostItems as $item): ?>

            <div>

                <h2>
                    <?php echo htmlspecialchars($item["title"]); ?>
                </h2>

                <p>
                    <strong>Categorie:</strong>
                    <?php echo htmlspecialchars($item["category"]); ?>
                </p>

                <p>
                    <strong>Beschrijving:</strong>
                    <?php echo htmlspecialchars($item["description"]); ?>
                </p>

                <p>
                    <strong>Locatie:</strong>
                    <?php echo htmlspecialchars($item["location"]); ?>
                </p>

                <p>
                    <strong>Datum verloren:</strong>
                    <?php echo htmlspecialchars($item["lost_date"]); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?php echo htmlspecialchars($item["status"]); ?>
                </p>

                <!-- Alleen medewerkers mogen de status wijzigen -->
                <?php if (($_SESSION["role"] ?? "") == "medewerker"): ?>

                    <p>
                        <a href="update-status.php?id=<?php echo (int) $item["id"]; ?>&type=lost">
                            Status wijzigen
                        </a>
                    </p>

                <?php endif; ?>

                <!-- Matchvoorstellen -->
                <h3>Matchvoorstellen</h3>

                <?php
                $hasMatch = false;

                foreach ($matches as $match):
                    if ($match["lost_item_id"] == $item["id"]):
                        $hasMatch = true;
                ?>

                    <p>
                        <strong>Gevonden voorwerp:</strong>
                        <?php echo htmlspecialchars($match["found_title"]); ?>
                    </p>

                    <p>
                        <strong>Matchstatus:</strong>
                        <?php echo htmlspecialchars($match["status"]); ?>
                    </p>

                    <!-- Alleen reageren op nieuwe voorstellen -->
                    <?php if ($match["status"] == "voorgesteld"): ?>

                        <form method="POST" action="respond-match.php">

                            <input
                                type="hidden"
                                name="match_id"
                                value="<?php echo (int) $match["id"]; ?>"
                            >

                            <button
                                type="submit"
                                name="action"
                                value="accepteren"
                            >
                                Accepteren
                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="weigeren"
                            >
                                Weigeren
                            </button>

                        </form>

                    <?php endif; ?>

                <?php
                    endif;
                endforeach;
                ?>

                <?php if (!$hasMatch): ?>
                    <p>Geen matchvoorstellen beschikbaar.</p>
                <?php endif; ?>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <p>
        <a href="dashboard.php">Terug naar dashboard</a>
    </p>

</body>

</html>
