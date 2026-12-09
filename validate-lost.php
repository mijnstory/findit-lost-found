
<?php

function controleerVerliesmelding(array $gegevens): ?string
{
    $verplicht = [
        "title",
        "category",
        "description",
        "location",
        "lost_date"
    ];

    foreach ($verplicht as $veld) {
        if (trim((string)($gegevens[$veld] ?? "")) === "") {
            return "Vul alle verplichte velden in.";
        }
    }

    return null;
}
