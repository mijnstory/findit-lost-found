
<?php
session_start();

// Alleen ingelogde gebruikers
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/database.php";

// Controleer gebruikersrol
$isMedewerker = ($_SESSION["role"] ?? "") === "medewerker";

// Filters zijn alleen voor medewerkers beschikbaar
$category = $isMedewerker ? trim($_GET["category"] ?? "") : "";
$location = $isMedewerker ? trim($_GET["location"] ?? "") : "";
$foundDate = $isMedewerker ? trim($_GET["found_date"] ?? "") : "";

// Bouw de query veilig op
$sql = "SELECT id, title, category, description,
               location, found_date, status
        FROM found_items
        WHERE 1=1";

$params = [];

if ($isMedewerker) {
    if ($category !== "") {
        $sql .= " AND category = :category";
        $params["category"] = $category;
    }

    if ($location !== "") {
        $sql .= " AND location LIKE :location";
        $params["location"] = "%" . $location . "%";
    }

    if ($foundDate !== "") {
        $date = DateTimeImmutable::createFromFormat(
            "!Y-m-d",
            $foundDate
        );

        if (
            !$date ||
            $date->format("Y-m-d") !== $foundDate
        ) {
            http_response_code(400);
            exit("Ongeldige datum.");
        }

        $sql .= " AND found_date = :found_date";
        $params["found_date"] = $foundDate;
    }
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$foundItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Veilig weergeven van tekst
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Gevonden voorwerpen - FindIt</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h1>Gevonden voorwerpen</h1>

<?php if ($isMedewerker): ?>

    <h2>Gevonden voorwerpen filteren</h2>

    <form method="GET" action="found-items.php">

        <label for="category">Categorie</label>
        <input
            type="text"
            id="category"
            name="category"
            value="<?= e($category) ?>"
            placeholder="Bijvoorbeeld Elektronica"
        >

        <label for="location">Locatie</label>
        <input
            type="text"
            id="location"
            name="location"
            value="<?= e($location) ?>"
            placeholder="Bijvoorbeeld Amsterdam"
        >

        <label for="found_date">Datum gevonden</label>
        <input
            type="date"
            id="found_date"
            name="found_date"
            value="<?= e($foundDate) ?>"
        >

        <button type="submit">Filteren</button>

        <a href="found-items.php">Filters wissen</a>

    </form>

<?php endif; ?>

<?php if (count($foundItems) === 0): ?>

    <p>Geen gevonden voorwerpen beschikbaar.</p>

<?php else: ?>

    <?php foreach ($foundItems as $item): ?>

        <div class="found-item">

            <h2><?= e($item["title"]) ?></h2>

            <p>
                <strong>Categorie:</strong>
                <?= e($item["category"]) ?>
            </p>

            <p>
                <strong>Beschrijving:</strong>

                <?php if ($isMedewerker): ?>

                    <?= nl2br(e($item["description"])) ?>

                <?php else: ?>

                    <em>
                        Details zijn afgeschermd
                        om de eigenaar te beschermen.
                    </em>

                <?php endif; ?>
            </p>

            <p>
                <strong>Locatie:</strong>
                <?= e($item["location"]) ?>
            </p>

            <p>
                <strong>Datum gevonden:</strong>
                <?= e($item["found_date"]) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= e($item["status"]) ?>
            </p>

            <?php if ($isMedewerker): ?>

                <p>
                    <a href="update-status.php?id=<?= (int)$item["id"] ?>&amp;type=found">
                        Status wijzigen
                    </a>
                </p>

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
