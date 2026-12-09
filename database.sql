
-- FindIt Lost & Found
-- Database voor gebruikers, voorwerpen en matchvoorstellen

CREATE DATABASE IF NOT EXISTS findit_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE findit_db;

-- ==========================================
-- TABEL 1: GEBRUIKERS
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    -- Uniek nummer voor iedere gebruiker
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Naam van de gebruiker
    name VARCHAR(100) NOT NULL,

    -- E-mailadres moet uniek zijn
    email VARCHAR(150) NOT NULL UNIQUE,

    -- Hier wordt het gehashte wachtwoord opgeslagen
    password VARCHAR(255) NOT NULL,

    -- Rol van de gebruiker
    role VARCHAR(20) NOT NULL DEFAULT 'melder'
);

-- ==========================================
-- TABEL 2: VERLOREN VOORWERPEN
-- ==========================================

CREATE TABLE IF NOT EXISTS lost_items (
    -- Uniek nummer voor iedere verliesmelding
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Gebruiker die de melding heeft gemaakt
    user_id INT NOT NULL,

    -- Titel van het verloren voorwerp
    title VARCHAR(150) NOT NULL,

    -- Categorie van het voorwerp
    category VARCHAR(100) NOT NULL,

    -- Beschrijving van het voorwerp
    description TEXT NOT NULL,

    -- Locatie waar het voorwerp verloren is
    location VARCHAR(150) NOT NULL,

    -- Datum waarop het voorwerp verloren is
    lost_date DATE NOT NULL,

    -- Verborgen kenmerk voor eigendomscontrole
    secret_feature VARCHAR(255),

    -- Status van de melding
    status VARCHAR(50) NOT NULL DEFAULT 'open',

    -- Datum en tijd van registratie
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Koppeling met de users-tabel
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ==========================================
-- TABEL 3: GEVONDEN VOORWERPEN
-- ==========================================

CREATE TABLE IF NOT EXISTS found_items (
    -- Uniek nummer voor ieder gevonden voorwerp
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Medewerker die het voorwerp registreert
    user_id INT NOT NULL,

    -- Titel van het gevonden voorwerp
    title VARCHAR(150) NOT NULL,

    -- Categorie van het voorwerp
    category VARCHAR(100) NOT NULL,

    -- Beschrijving van het voorwerp
    description TEXT NOT NULL,

    -- Locatie waar het voorwerp gevonden is
    location VARCHAR(150) NOT NULL,

    -- Datum waarop het voorwerp gevonden is
    found_date DATE NOT NULL,

    -- Status van het gevonden voorwerp
    status VARCHAR(50) NOT NULL DEFAULT 'open',

    -- Datum en tijd van registratie
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Koppeling met de users-tabel
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ==========================================
-- TABEL 4: MATCHVOORSTELLEN
-- ==========================================

CREATE TABLE IF NOT EXISTS matches (
    -- Uniek nummer voor ieder matchvoorstel
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Verwijzing naar het verloren voorwerp
    lost_item_id INT NOT NULL,

    -- Verwijzing naar het gevonden voorwerp
    found_item_id INT NOT NULL,

    -- Status van het matchvoorstel
    -- voorgesteld, geaccepteerd of geweigerd
    status VARCHAR(20) NOT NULL DEFAULT 'voorgesteld',

    -- Automatisch berekende matchscore van 0 tot 100
    matchscore TINYINT UNSIGNED DEFAULT NULL,

    -- Datum en tijd waarop de match is voorgesteld
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Koppeling met het verloren voorwerp
    FOREIGN KEY (lost_item_id) REFERENCES lost_items(id),

    -- Koppeling met het gevonden voorwerp
    FOREIGN KEY (found_item_id) REFERENCES found_items(id)
);
