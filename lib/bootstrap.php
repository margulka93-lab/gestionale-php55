<?php
set_magic_quotes_runtime(0);

$GLOBALS['anomalie'] = array();

function __autoload($classe)
{
    require dirname(__FILE__) . '/' . $classe . '.php';
}

function gestore_errori($errno, $errstr, $errfile, $errline, $errcontext)
{
    if (error_reporting() === 0) {
        return true; // chiamata soppressa con @
    }
    if ($errno == E_DEPRECATED || $errno == E_STRICT) {
        return false;
    }
    $GLOBALS['anomalie'][] = basename($errfile) . ': ' . $errstr;
    return true;
}
set_error_handler('gestore_errori');

function stampa_anomalie()
{
    echo "Anomalie registrate: " . count($GLOBALS['anomalie']) . "\n";
    while (list($i, $testo) = each($GLOBALS['anomalie'])) {
        echo "  [" . ($i + 1) . "] " . $testo . "\n";
    }
}

require dirname(__FILE__) . '/funzioni.php';
