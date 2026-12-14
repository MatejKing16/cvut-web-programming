# Jednoduchá architektura projektu

Cíl: zadám jméno, vyberu kurz, potvrdím a uvidím přihlášku.

## Čtyři stránky

    index.html       → vyber.php        → potvrzeni.php     → prehled.php
    FORMULÁŘ 1         FORMULÁŘ 2         FORMULÁŘ 3           ULOŽENÍ A VÝPIS
    zadám jméno        vyberu kurz        potvrdím údaje       INSERT a JOIN

Co se posílá metodou POST:

    první → druhý:   jmeno
    druhý → třetí:   jmeno + kurz_id
    třetí → přehled: jmeno + kurz_id

Jméno se samo mezi stránkami nezachová. Druhý a třetí formulář ho proto předají ve skrytém poli input type="hidden". Třetí formulář stejně předá ID kurzu.

## Soubory

| Soubor | Co dělá |
| --- | --- |
| index.html | Políčko pro jméno a tlačítko. |
| vyber.php | Načte jméno, uloží cookie a nabídne kurzy z databáze. |
| potvrzeni.php | Podle ID najde kurz a nabídne poslední potvrzení. |
| prehled.php | Při POST uloží přihlášku, při běžném otevření vypíše přihlášky. |
| spojeni.php | Společné připojení k databázi. |
| styl.css | Písmo, mezery a okraje tabulky. |
| databaze.sql | Dvě tabulky a ukázková data pro import. |

## Dvě tabulky

    kurzy                       prihlasky
    -----                       ---------
    id                          id
    nazev                       jmeno
                                kurz_id → kurzy.id

Příklad: Kurz číslo 2 se jmenuje PHP. Jana má přihlášku s kurz_id = 2.
JOIN z toho vytvoří řádek „Jana – PHP“.

Cena ani aktivita kurzu se v této verzi neřeší.

## Tři důležité věci

1. POST předává data z formuláře do dalšího PHP souboru.
2. Databáze uchovává nabídku kurzů a uložené přihlášky.
3. Cookie si v prohlížeči na hodinu pamatuje jméno a přehled ho vypíše.

WHERE je v potvrzeni.php: vybírá kurz podle jeho ID.
JOIN je v prehled.php: spojuje přihlášky s názvy kurzů.
INSERT je také v prehled.php: vloží novou přihlášku.

## Proč je v přehledu jedna podmínka

Pokud přišel formulář metodou POST, uložíme přihlášku. Potom prohlížeč přesměrujeme zpět na přehled, tentokrát metodou GET. Při GET už nic neukládáme a jen zobrazíme tabulku. Obnovení stránky tak neopakuje INSERT.

## Pořadí ručního psaní

1. databaze.sql – vytvoř tabulky a ukázkové kurzy.
2. spojeni.php – připoj se k databázi.
3. index.html – napiš formulář pro jméno.
4. vyber.php – nejprve jen vypiš přijaté jméno, pak přidej výběr kurzu.
5. potvrzeni.php – vypiš oba údaje a přidej potvrzovací formulář.
6. prehled.php – vlož přihlášku a vypiš tabulku přes JOIN.
7. Doplň cookie a styl.css.

U každého kroku si řekni: Odkud údaj přišel? Kde ho mám? Kam ho posílám dál?