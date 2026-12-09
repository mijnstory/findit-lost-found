
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/../includes/validate-lost.php";

class LostValidationTest extends TestCase
{
    private function geldigeGegevens(): array
    {
        return [
            "title" => "Telefoon",
            "category" => "Elektronica",
            "description" => "Zwarte Samsung",
            "location" => "Amsterdam",
            "lost_date" => "2026-10-20"
        ];
    }

    public function testGeldigeMelding(): void
    {
        $this->assertNull(
            controleerVerliesmelding($this->geldigeGegevens())
        );
    }

    public function testLegeTitel(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["title"] = "";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testLegeCategorie(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["category"] = "";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testLegeBeschrijving(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["description"] = "";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testLegeLocatie(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["location"] = "";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testLegeDatum(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["lost_date"] = "";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testAlleenSpaties(): void
    {
        $gegevens = $this->geldigeGegevens();
        $gegevens["location"] = "   ";

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }

    public function testOntbrekendVeld(): void
    {
        $gegevens = $this->geldigeGegevens();
        unset($gegevens["title"]);

        $this->assertSame(
            "Vul alle verplichte velden in.",
            controleerVerliesmelding($gegevens)
        );
    }
}
