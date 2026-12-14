# Krátké poznámky k obhajobě

## Co říct o projektu

„Aplikace přihlašuje člověka na kurz. Tři formuláře si předávají jméno a ID kurzu metodou POST. Po potvrzení uložím přihlášku do databáze. JOIN propojí přihlášky s názvy kurzů. Cookie si pamatuje poslední jméno. Vzhled je v CSS.“

## 1. Předání formuláře

- action určuje cílový soubor.
- method="post" odešle data v těle požadavku.
- name="jmeno" pojmenuje hodnotu.
- $_POST["jmeno"] hodnotu přečte v PHP.
- type="hidden" předá hodnotu dál, aniž by bylo políčko vidět.
- select zobrazí název kurzu, ale odešle ID z value vybrané option.

Proměnná v PHP sama nepřejde na jinou stránku. Musíme ji předat.
Skryté pole není tajné: uživatel ho může změnit.

## 2. Databáze

Tabulka kurzy obsahuje id a nazev.
Tabulka prihlasky obsahuje id, jmeno a kurz_id.

Jednomu kurzu může patřit více přihlášek. Název kurzu proto neukládáme opakovaně do každé přihlášky.

- SELECT čte data.
- WHERE id = ... vybere jeden kurz.
- INSERT INTO přidá přihlášku.
- JOIN propojí řádky, pro které prihlasky.kurz_id = kurzy.id.
- PRIMARY KEY jednoznačně označuje řádek.
- AUTO_INCREMENT přidělí nové ID automaticky.
- FOREIGN KEY brání odkazu na neexistující kurz.

## 3. Tři kroky vložení

    mysqli_prepare(...)          připraví SQL s otazníky
    mysqli_stmt_bind_param(...)  přiřadí hodnoty k otazníkům
    mysqli_stmt_execute(...)     provede příkaz

"si" znamená text a celé číslo. Díky oddělení dat od SQL funguje i jméno s apostrofem.

V potvrzení vkládáme do SELECT přímo ID, ale až po převodu (int) na celé číslo. Textové jméno takto do SQL nevkládáme.

## 4. Cookie

    setcookie("jmeno", $jmeno, time() + 3600);

Uloží jméno v prohlížeči na hodinu. Musí být před HTML, protože se posílá v HTTP hlavičce. Prohlížeč cookie připojí k dalším požadavkům. V přehledu ji čteme pomocí $_COOKIE["jmeno"].

Bez zadané cesty cookie platí pro adresář stránky, která ji nastavila.
Cookie jen připomíná jméno. Data mezi formuláři stále předáváme přes POST.

## Další příkazy

| Zápis | Význam |
| --- | --- |
| require "spojeni.php" | Načte společné připojení. |
| mysqli_connect | Připojí server, uživatele a heslo ke zvolené databázi. |
| mysqli_set_charset | Nastaví kódování spojení pro české znaky. |
| mysqli_query | Provede SQL dotaz. |
| mysqli_fetch_assoc | Načte další řádek jako pole s názvy sloupců. |
| while | Opakuje výpis pro každý další řádek. |
| (int) | Převede hodnotu na celé číslo. |
| echo | Vypíše hodnotu do stránky. |
| Tečka . | Spojí texty. |
| htmlspecialchars | Převede zvláštní znaky na bezpečný HTML zápis. ENT_QUOTES zahrne oba druhy uvozovek. |
| ?? | Použije náhradní hodnotu, pokud původní neexistuje nebo je null. |
| $_SERVER["REQUEST_METHOD"] | Zjistí, zda přišel POST nebo GET. |
| header s Location a kódem 303 | Přesměruje po uložení na přehled pomocí GET. |
| exit | Ukončí aktuální skript. |

PHP běží na serveru, HTML zobrazuje prohlížeč, CSS určuje vzhled a SQL pracuje s databází.

## Co předvést

1. Projdi tři formuláře a ukaž nový řádek v přehledu.
2. Ukaž zapamatované jméno z cookie.
3. Obnov přehled: další přihláška nepřibude.
4. V phpMyAdmin ukaž dvě tabulky a vazbu podle ID kurzu.