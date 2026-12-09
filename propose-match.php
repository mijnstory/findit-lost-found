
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

$message = "";
$matchscore = null;

// Bereken de overeenkomst tussen twee voorwerpen
function berekenMatchscore($lost, $found) {
    $score = 0;

    // Zelfde categorie: 40 punten
    if (strtolower(trim($lost["category"])) == strtolower(trim($found["category"]))) {
        $score += 40;
    }

    // Zelfde locatie: 30 punten
    if (strtolower(trim($lost["location"])) == strtolower(trim($found["location"]))) {
        $score += 30;
    }

    // Zelfde datum: 20 punten
    if ($lost["lost_date"] == $found["found_date"]) {
        $score += 20;
    }

    // Zelfde titel: 10 punten
    if (strtolower(trim($lost["title"])) == strtolower(trim($found["title"]))) {
        $score += 10;
    }

    return $score;
}

// Haal alle verloren voorwerpen op
$stmt = $pdo->query("SELECT id, title FROM lost_items ORDER BY id DESC");
$lostItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Haal de ingevulde filters op
$category = trim((string) filter_input(INPUT_GET, "category"));
$location = trim((string) filter_input(INPUT_GET, "location"));
$date = (string) filter_input(INPUT_GET, "date");

// Zoek gevonden voorwerpen met de filters
$sql = "SELECT id, title FROM found_items
        WHERE category LIKE ?
        AND location LIKE ?";

$params = ["%$category%", "%$location%"];

// Filter alleen op datum als deze is ingevuld
if ($date !== "") {
    $sql .= " AND found_date = ?";
    $params[] = $date;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$foundItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Controleer of het matchformulier is verstuurd
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $lostId = filter_input(INPUT_POST, "lost_item_id", FILTER_VALIDATE_INT);
    $foundId = filter_input(INPUT_POST, "found_item_id", FILTER_VALIDATE_INT);
    $action = $_POST["action"] ?? "berekenen";

    if (!$lostId || !$foundId) {
        $message = "Selecteer twee geldige voorwerpen.";
    } else {

        // Haal het verloren voorwerp op
        $stmt = $pdo->prepare("SELECT * FROM lost_items WHERE id = ?");
        $stmt->execute([$lostId]);
        $lost = $stmt->fetch(PDO::FETCH_ASSOC);

        // Haal het gevonden voorwerp op
        $stmt = $pdo->prepare("SELECT * FROM found_items WHERE id = ?");
        $stmt->execute([$foundId]);
        $found = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$lost || !$found) {
            $message = "Een van de voorwerpen bestaat niet.";
        } else {

            // Bereken de matchscore
            $matchscore = berekenMatchscore($lost, $found);

            // Alleen opslaan als de medewerker een match voorstelt
            if ($action === "voorstellen") {

                // Controleer of de match al bestaat
                $stmt = $pdo->prepare(
                    "SELECT COUNT(*) FROM matches
                     WHERE lost_item_id = ?
                     AND found_item_id = ?
                     AND status IN ('voorgesteld', 'geaccepteerd')"
                );

                $stmt->execute([$lostId, $foundId]);

                if ($stmt->fetchColumn() > 0) {
                    $message = "Deze match is al voorgesteld of geaccepteerd.";
                } else {

                    // Sla het matchvoorstel en de matchscore op
                    $stmt = $pdo->prepare(
                        "INSERT INTO matches
                         (lost_item_id, found_item_id, status, matchscore)
                         VALUES (?, ?, 'voorgesteld', ?)"
                    );

                    $stmt->execute([$lostId, $foundId, $matchscore]);

                    $message = "Matchvoorstel succesvol opgeslagen!";
                }

            } elseif ($action === "berekenen") {
                $message = "Bekijk de matchscore voordat je een match voorstelt.";
            } else {
                $message = "Ongeldige actie.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Match voorstellen - FindIt</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Match voorstellen</h1>

    <!-- Toon een melding -->
    <?php if ($message != ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Filterformulier -->
    <h2>Mogelijke matches filteren</h2>

    <form method="GET">

        <label>Categorie:</label>
        <input type="text" name="category"
               value="<?= htmlspecialchars($category) ?>">

        <label>Locatie:</label>
        <input type="text" name="location"
               value="<?= htmlspecialchars($location) ?>">

        <label>Datum:</label>
        <input type="date" name="date"
               value="<?= htmlspecialchars($date) ?>">

        <button type="submit">Filteren</button>

        <a href="propose-match.php">Filters wissen</a>

    </form>

    <!-- Toon de automatische matchscore -->
    <?php if ($matchscore !== null): ?>

        <h2>Automatische matchscore</h2>

        <p>Overeenkomst: <strong><?= $matchscore ?>%</strong></p>

        <?php if ($matchscore >= 70): ?>
            <p>Hoge overeenkomst.</p>
        <?php elseif ($matchscore >= 40): ?>
            <p>Gemiddelde overeenkomst.</p>
        <?php else: ?>
            <p>Lage overeenkomst.</p>
        <?php endif; ?>

        <p>De medewerker beslist zelf of dit een goede match is.</p>

    <?php endif; ?>

    <h2>Voorwerpen koppelen</h2>

    <?php if (count($foundItems) == 0): ?>
        <p>Geen mogelijke matches gevonden.</p>
    <?php endif; ?>

    <!-- Formulier voor matchvoorstellen -->
    <form method="POST">

        <label>Verloren voorwerp:</label>

        <select name="lost_item_id" required>

            <option value="">Kies een verloren voorwerp</option>

            <?php foreach ($lostItems as $item): ?>

                <option value="<?= (int)$item["id"] ?>"
                    <?= isset($lostId) && $lostId == $item["id"] ? "selected" : "" ?>>

                    <?= htmlspecialchars($item["title"]) ?>
                    (ID: <?= (int)$item["id"] ?>)

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Gevonden voorwerp:</label>

        <select name="found_item_id" required>

            <option value="">Kies een gevonden voorwerp</option>

            <?php foreach ($foundItems as $item): ?>

                <option value="<?= (int)$item["id"] ?>"
                    <?= isset($foundId) && $foundId == $item["id"] ? "selected" : "" ?>>

                    <?= htmlspecialchars($item["title"]) ?>
                    (ID: <?= (int)$item["id"] ?>)

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit" name="action" value="berekenen">
            Matchscore berekenen
        </button>

        <button type="submit" name="action" value="voorstellen">
            Match voorstellen
        </button>

    </form>

    <p>
        <a href="dashboard.php">Terug naar dashboard</a>
    </p>

</body>
</html>
