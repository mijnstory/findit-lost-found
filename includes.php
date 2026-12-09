
<?php

function bepaalMatchStatus(string $action): ?string
{
    if ($action === "accepteren") {
        return "geaccepteerd";
    }

    if ($action === "weigeren") {
        return "geweigerd";
    }

    return null;
}
