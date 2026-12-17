# Gestionale ordini e magazzino (legacy PHP 5.5)

> **Codice volutamente obsoleto, da usare solo come banco di prova.**
> Gira su PHP 5.5, che non riceve più correzioni di sicurezza. Non metterlo
> in produzione e non esporlo in rete.

Applicazione a riga di comando e web: catalogo, preventivi, evasione ordini, fatture,
report, export JSON/HTML e copia del catalogo su MySQL. Tutti i dati sono fittizi.

## Requisiti
- PHP 5.5 con estensione `xml` (serve a `utf8_encode`); `mysql` solo per `sync-db`
- Windows (PHP portabile, senza installazione), Linux o container

## Uso
    php index.php catalogo|ordini|fatture|report|export|sync-db

## Interfaccia web
    php -S localhost:8000 -t public
Poi aprire http://localhost:8000 (Ctrl+C per fermare). Solo per uso locale.

## Test
    php tests/run.php            # output identico a quello di PHP 5.5.38
    php tests/run.php --strict   # dopo l'upgrade: nemmeno un "Deprecated"

Il caso `sync-db` si attiva solo se sono definite le variabili
d'ambiente DB_HOST (usare 127.0.0.1), DB_USER, DB_PASSWORD, DB_NAME.
Usare un database di prova vuoto.

## Regole per l'upgrade
Obiettivo: PHP 8.x con `tests/run.php --strict` senza fallimenti.
Non modificare `tests/` e `data/`. Mantenere in `index.php` la lettura di
GESTIONALE_STRICT. L'originale in modalità `--strict` mostra dei Deprecated: è atteso.
