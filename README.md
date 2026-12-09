
# FindIt Lost & Found

## Projectomschrijving

FindIt is een webapplicatie voor het melden, beheren en terugvinden van verloren en gevonden voorwerpen.

De applicatie is ontwikkeld voor CityHub Services. Het doel is om verloren en gevonden voorwerpen centraal te registreren en medewerkers te helpen bij het vinden van mogelijke matches.

Student: Mohamed-Naim Bouzbiba
Project: FindIt Lost & Found
Werkproces: KT1-W3 Realisatie

## Gebruikte technieken

- PHP
- HTML
- CSS
- MySQL
- XAMPP
- GitHub
- PHPUnit

## Functies

### Melder

- Account registreren.
- Inloggen en uitloggen.
- Verloren voorwerpen melden.
- Eigen verliesmeldingen en statussen bekijken.
- Matchvoorstellen accepteren of weigeren.

### Medewerker

- Gevonden voorwerpen registreren.
- Gevonden voorwerpen bekijken.
- Mogelijke matches filteren op categorie, locatie en datum.
- Automatische matchscore berekenen.
- Matches voorstellen.
- Reacties op matchvoorstellen bekijken.
- Status van voorwerpen wijzigen.

## Installatie

1. Plaats het project in:

   C:\xampp\htdocs\findit-lost-found

2. Start Apache en MySQL in XAMPP.
3. Open phpMyAdmin via http://localhost/phpmyadmin/
4. Importeer database/database.sql.
5. Controleer de databaseverbinding in config/database.php.
6. Open de applicatie via:

   http://localhost/findit-lost-found/

7. Registreer een account om de applicatie te gebruiken.

Een nieuw account krijgt standaard de rol melder.
Voor een medewerkersaccount moet de rol in de
lokale database worden ingesteld op medewerker.

## Database

De applicatie gebruikt vier hoofdtabellen:

| Tabel | Doel |
|---|---|
| users | Gebruikers, wachtwoorden en rollen opslaan |
| lost_items | Verloren voorwerpen opslaan |
| found_items | Gevonden voorwerpen opslaan |
| matches | Matchvoorstellen, reacties en matchscore opslaan |

De tabellen zijn met elkaar verbonden door middel
van primary keys en foreign keys.

De matches-tabel bevat de ID's van het verloren en
gevonden voorwerp, de status, de matchscore en de
datum waarop de match is voorgesteld.

## Automatische matchscore

De applicatie berekent hoe goed een verloren en
gevonden voorwerp overeenkomen.

| Kenmerk | Punten |
|---|---:|
| Dezelfde categorie | 40 |
| Dezelfde locatie | 30 |
| Dezelfde datum | 20 |
| Dezelfde titel | 10 |
| Totaal | 100 |

De medewerker kan de matchscore bekijken voordat
hij een match voorstelt.

Wanneer een match wordt voorgesteld, wordt de
score opgeslagen in de database.

De matchscore is alleen een hulpmiddel.
De medewerker neemt zelf de uiteindelijke beslissing.

## Mappenstructuur

| Map | Inhoud |
|---|---|
| config/ | Databaseverbinding |
| css/ | Vormgeving van de applicatie |
| database/ | SQL-installatiebestand |
| includes/ | Herbruikbare functies en validatie |
| tests/ | Automatische tests |
| vendor/ | Externe bibliotheken voor PHPUnit |

De belangrijkste PHP-pagina's staan in de hoofdmap.

Door databasebestanden, validatie, vormgeving en
tests van elkaar te scheiden, is de applicatie
overzichtelijker en makkelijker te onderhouden.

## Koppeling tussen eisen, ontwerp, planning en code

| Eis | Functionaliteit | Ontwerp | Planning bouw | Bestand |
|---|---|---|---|---|
| FE-01 | Verloren voorwerp melden | Verliesformulier | T-09 | report-lost.php |
| FE-02 | Eigen meldingen en status bekijken | Meldingenoverzicht | T-10 | lost-items.php |
| FE-03 | Match accepteren of weigeren | Matchreactie | T-11 | respond-match.php |
| FE-04 | Gevonden voorwerp registreren | Vondstformulier | T-12 | report-found.php |
| FE-05 | Mogelijke matches filteren | Filterfunctie | T-13 | propose-match.php |
| FE-06 | Match voorstellen en reactie volgen | Matchproces | T-14 | propose-match.php en match-overview.php |
| FE-07 | Geheime kenmerken afschermen | Gebruikersrechten | T-15 | found-items.php |
| FE-08 | Automatische matchscore berekenen | Matchscoreberekening | T-16 | propose-match.php |

Deze eisen en taaknummers komen uit mijn
oorspronkelijke ontwerp en projectplanning.

## Technische eisen

- De applicatie is ontwikkeld met PHP, HTML en CSS.
- Gegevens worden opgeslagen in een MySQL-database.
- Databasequery's met gebruikersinvoer maken gebruik
  van prepared statements.
- De applicatie wordt handmatig en met PHPUnit getest.
- De broncode wordt bijgehouden in GitHub.

## Beveiliging

De applicatie gebruikt verschillende maatregelen
om gegevens en gebruikers te beschermen.

- Wachtwoorden worden gehasht met password_hash().
- Bij het inloggen wordt password_verify() gebruikt.
- Prepared statements beschermen tegen SQL-injectie.
- Sessies houden bij welke gebruiker is ingelogd.
- Gebruikersrollen bepalen welke functies beschikbaar zijn.
- Melders kunnen alleen hun eigen verliesmeldingen bekijken.
- Alleen medewerkers mogen matches voorstellen.
- Alleen de eigenaar van een verliesmelding mag
  reageren op het bijbehorende matchvoorstel.
- HTML-uitvoer wordt op verschillende plaatsen
  beveiligd met htmlspecialchars().
- Verplichte invoervelden worden gecontroleerd.
- De beschrijving van gevonden voorwerpen wordt
  afgeschermd voor melders.

## Verschillen tussen ontwerp en realisatie

Tijdens de eerste realisatie waren niet alle acht
functionele eisen volledig uitgewerkt.

De databaseverbinding, gebruikersrechten en het
matchproces kostten meer tijd dan oorspronkelijk
was gepland. Hierdoor waren sommige functies
nog niet volledig beschikbaar.

Tijdens de herkansing heb ik de applicatie
verbeterd aan de hand van de ontvangen feedback.

| Onderdeel | Eerdere situatie | Verbetering |
|---|---|---|
| FE-05 | Mogelijke matches konden niet volledig worden gefilterd. | Filters op categorie, locatie en datum toegevoegd aan de matchpagina. |
| FE-06 | Medewerkers konden reacties niet goed volgen. | Een apart matchoverzicht toegevoegd voor medewerkers. |
| FE-08 | De matchscore werd pas tijdens het voorstellen getoond en niet opgeslagen. | De score kan vooraf worden berekend en wordt opgeslagen in de database. |
| Database | De matches-tabel ontbrak in het SQL-installatiebestand. | De matches-tabel en matchscorekolom toegevoegd. |
| Dashboard | Niet alle functies waren bereikbaar vanuit het dashboard. | Links naar matchvoorstellen en het matchoverzicht toegevoegd. |
| Mappenstructuur | Veel bestanden stonden in de hoofdmap. | SQL-bestanden en herbruikbare functies in aparte mappen geplaatst. |
| GitHub | Niet alle broncode stond in de repository. | Ontbrekende applicatiebestanden toegevoegd. |

## Resterende afwijkingen en aandachtspunten

De applicatie gebruikt een eenvoudige PHP-structuur
zonder framework. Hiervoor is gekozen om de code
begrijpelijk en onderhoudbaar te houden.

Bij gevonden voorwerpen wordt de volledige
beschrijving afgeschermd voor melders, in plaats
van openbare en geheime kenmerken in afzonderlijke
velden op te slaan.

Uit eerdere tests bleek dat toekomstige datums
en dubbele registraties mogelijk waren.
Deze punten blijven aandachtspunten zolang ze
niet opnieuw zijn gecontroleerd en opgelost.

Oude matchvoorstellen bevatten mogelijk nog geen
matchscore, omdat deze zijn aangemaakt voordat
de matchscorekolom werd toegevoegd.

## Testen

De applicatie wordt getest met handmatige tests
en automatische PHPUnit-tests.

Na het verbeteren van de mappenstructuur zijn
alle 13 automatische tests geslaagd.

Resultaat:

OK (13 tests, 13 assertions)

De automatische tests kunnen vanuit de hoofdmap
worden uitgevoerd met:

vendor\bin\phpunit

Daarnaast is tijdens de herkansing gecontroleerd
of de automatische matchscore wordt weergegeven
en wordt opgeslagen in de database.

Alle acht functionele eisen worden afzonderlijk
gecontroleerd bij de eindcontrole van de applicatie.

## Versiebeheer

Voor het bijhouden van de broncode gebruik ik GitHub.

Tijdens de ontwikkeling en herkansing worden
wijzigingen vastgelegd met commits.

De commitberichten beschrijven welke onderdelen
zijn toegevoegd, aangepast of verbeterd.

De hoofdversie van de applicatie staat op de
main-branch.

## GitHub

https://github.com/mijnstory/findit-lost-found

## Conclusie

Tijdens de herkansing heb ik de ontbrekende en
onvolledige onderdelen van FindIt verder uitgewerkt.

De applicatie is uitgebreid met filters,
een matchoverzicht en een verbeterde automatische
matchscore. Daarnaast zijn de database,
mappenstructuur en documentatie verbeterd.

Hiermee heb ik de belangrijkste verbeterpunten
uit mijn eerdere beoordeling aangepakt.
