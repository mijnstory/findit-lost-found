
<?php
// Toon PHP-fouten tijdens het testen
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Laad de functie voor de matchstatus
require_once __DIR__ . "/includes/includes.php";

// Start de sessie
session_start();

// Controleer of de gebruiker is ingelogd
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Haal de databaseverbinding op
require_once __DIR__ . "/config/database.php";

// Alleen formulierverzoeken toestaan
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Ongeldige aanvraag.");
}

// Haal de gegevens uit het formulier
$matchId = filter_input(INPUT_POST, "match_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

// Controleer de invoer
if (!$matchId || !in_array($action, ["accepteren", "weigeren"], true)) {
    die("Ongeldige gegevens.");
}

// Controleer of de match bij de ingelogde gebruiker hoort
$stmt = $pdo->prepare(
    "SELECT matches.id
     FROM matches
     JOIN lost_items ON matches.lost_item_id = lost_items.id
     WHERE matches.id = ?
     AND lost_items.user_id = ?
     AND matches.status = 'voorgesteld'"
);

$stmt->execute([
    $matchId,
    $_SESSION["user_id"]
]);

// Stop als de gebruiker geen toegang heeft
if (!$stmt->fetch()) {
    die("Geen toegang of deze match is al behandeld.");
}

// Bepaal de nieuwe status via onze functie
$status = bepaalMatchStatus($action);

// Sla de reactie op in de database
$stmt = $pdo->prepare(
    "UPDATE matches
     SET status = ?
     WHERE id = ?
     AND status = 'voorgesteld'"
);

$stmt->execute([
    $status,
    $matchId
]);

// Stuur de gebruiker terug naar zijn verliesmeldingen
header("Location: lost-items.php");
exit;
