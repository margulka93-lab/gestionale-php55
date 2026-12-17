<?php
/**
 * Confronta l'output dell'applicazione con quello registrato su PHP 5.5.38.
 *   php tests/run.php              confronto funzionale
 *   php tests/run.php --strict     in piu': nessun messaggio Deprecated
 *   php tests/run.php --registra   rigenera gli attesi (SOLO con PHP 5.5)
 * Questo file NON va modificato dall'upgrade.
 */
$radice = dirname(dirname(__FILE__));
$registra = in_array('--registra', $argv, true);
$strict = in_array('--strict', $argv, true);
if ($registra && PHP_VERSION_ID >= 50600) {
    exit("Gli attesi si registrano solo con PHP 5.5\n");
}
putenv('GESTIONALE_STRICT=' . ($strict ? '1' : ''));

$falliti = 0;
$casi = array('catalogo', 'ordini', 'fatture', 'report', 'export');
array_push($casi, 'web-catalogo', 'web-ricerca', 'web-preventivo', 'web-errore', 'web-fatture');
if (getenv('DB_HOST')) {
    $casi[] = 'sync-db'; // richiede MySQL/MariaDB: DB_HOST, DB_USER, DB_PASSWORD, DB_NAME
}
foreach ($casi as $caso) {
    $script = strpos($caso, 'web-') === 0 ? '/tests/web.php' : '/index.php';
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($radice . $script) . ' ' . $caso . ' 2>&1';
    $righe = array();
    exec($cmd, $righe, $codice);
    $output = implode("\n", $righe) . "\n";
    $file = $radice . '/tests/expected/' . $caso . '.txt';
    if ($registra) {
        file_put_contents($file, $output);
        echo "REGISTRATO $caso\n";
        continue;
    }
    $atteso = file_get_contents($file);
    if ($codice === 0 && $output === $atteso) {
        echo "OK       $caso\n";
        continue;
    }
    $falliti++;
    echo "FALLITO  $caso (exit $codice)\n";
    $a = explode("\n", $atteso);
    $o = explode("\n", $output);
    $mostrate = 0;
    for ($i = 0; $i < max(count($a), count($o)) && $mostrate < 3; $i++) {
        $x = isset($a[$i]) ? $a[$i] : '(manca)';
        $y = isset($o[$i]) ? $o[$i] : '(manca)';
        if ($x !== $y) {
            echo "   riga " . ($i + 1) . "\n     atteso:   $x\n     ottenuto: $y\n";
            $mostrate++;
        }
    }
}
echo "PHP " . PHP_VERSION . " - falliti: $falliti/" . count($casi) . "\n";
exit($falliti ? 1 : 0);
