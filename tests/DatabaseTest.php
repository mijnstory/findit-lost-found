<?php

use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    public function testDatabaseVerbinding(): void
    {
        require __DIR__ . "/../config/database.php";

        $this->assertInstanceOf(PDO::class, $pdo);
    }

    public function testMatchesTabel(): void
    {
        require __DIR__ . "/../config/database.php";

        $stmt = $pdo->query("SHOW TABLES LIKE 'matches'");

        $this->assertNotFalse($stmt->fetch());
    }
}
