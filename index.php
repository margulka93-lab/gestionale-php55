<?php
/**
 * Gestionale ordini e magazzino (applicazione legacy PHP 5.5)
 * Uso: php index.php catalogo|ordini|fatture|report|export|sync-db
 */
error_reporting(getenv('GESTIONALE_STRICT') ? -1 : E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', '1');
date_default_timezone_set('Europe/Rome');

require dirname(__FILE__) . '/lib/bootstrap.php';

$comando = isset($argv[1]) ? $argv[1] : 'aiuto';
$app = new Applicazione(dirname(__FILE__) . '/data');

switch ($comando) {
    case 'catalogo': $app->catalogo(); break;
    case 'ordini':   $app->ordini();   break;
    case 'fatture':  $app->fatture();  break;
    case 'report':   $app->report();   break;
    case 'export':   $app->export();   break;
    case 'sync-db':  $app->syncDb();   break;
    default:
        echo "Comandi: catalogo, ordini, fatture, report, export, sync-db\n";
}

stampa_anomalie();
