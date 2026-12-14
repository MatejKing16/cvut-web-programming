# Jednoduchá přihláška na kurz

Tři formuláře: jméno → výběr kurzu → potvrzení.
Čtvrtá stránka přihlášku uloží a zobrazí seznam.

## Spuštění

1. Zapni Apache a MySQL v XAMPP.
2. Složku projekt-kurzy zkopíruj do C:\xampp\htdocs.
3. V http://localhost/phpmyadmin/ importuj databaze.sql. Pokud už jsou tabulky připravené, import neopakuj.
4. Otevři http://localhost/projekt-kurzy/.
5. Zadej jméno, vyber kurz a potvrď. V přehledu uvidíš nový řádek i jméno uložené v cookie.

Připojení je ve spojeni.php: databáze projekt_kurzy, uživatel root, prázdné heslo.
Po změnách překopíruj soubory do XAMPP. Starší ulozit.php už projekt nepoužívá.

## Splněné zadání

| Požadavek | Kde |
| --- | --- |
| Dvě tabulky | kurzy a prihlasky |
| Tři formuláře | index.html, vyber.php, potvrzeni.php |
| Více PHP souborů | vyber.php, potvrzeni.php, prehled.php, spojeni.php |
| Předání dat | POST a skrytá pole |
| Cookie | Zápis ve vyber.php, čtení v prehled.php |
| Čtení a ukládání | SELECT a INSERT |
| WHERE | Výběr jednoho kurzu v potvrzeni.php |
| JOIN dvou tabulek | Výpis v prehled.php |
| Styly | styl.css |
| Struktura a data v SQL | databaze.sql |

K odevzdání přilož index.html, všechny čtyři PHP soubory, styl.css a databaze.sql.
ARCHITEKTURA.md je krátká mapa projektu. OBHAJOBA.md vysvětluje základní příkazy.

Program je jednoduchá místní školní ukázka. Procházej formuláře od začátku a používej vyplněné zkušební údaje. Ruční otevření prostředních stránek bez POST nebo změna skrytého ID na neexistující kurz není obsloužena vlastní chybovou stránkou. Jména v přehledu jsou společná pro všechny návštěvníky; cookie není přihlášení.

Při opakovaném projití formulářů vznikne další přihláška. Obnovení samotného přehledu ji znovu nevytvoří.

SQL obsahuje definice tabulek a jednotlivé INSERT příkazy. Nový export lze vytvořit v phpMyAdmin: vyber databázi → Export → SQL. Pro jeden INSERT na řádek ve vlastním nastavení vypni rozšířené INSERT příkazy.