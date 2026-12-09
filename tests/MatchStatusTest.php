<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../includes/includes.php";

class MatchStatusTest extends TestCase
{
    public function testAccepteren(): void
    {
        $this->assertSame("geaccepteerd", bepaalMatchStatus("accepteren"));
    }

    public function testWeigeren(): void
    {
        $this->assertSame("geweigerd", bepaalMatchStatus("weigeren"));
    }

    public function testOngeldigeActie(): void
    {
        $this->assertNull(bepaalMatchStatus("verwijderen"));
    }
}
