
<?php

// Gegevens voor de lokale database
$host = "localhost";

// Normale website gebruikt findit_db
// PHPUnit gebruikt findit_test
$dbname = getenv("FINDIT_TEST_DB") === "1"
    ? "findit_test"
    : "findit_db";

$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Er is een probleem met de databaseverbinding.");
}
?>
