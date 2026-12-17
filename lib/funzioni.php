<?php
/** Formatta un importo in euro. */
function euro($importo)
{
    return 'EUR ' . number_format($importo, 2, '.', '');
}

/** Legge un CSV separato da ';' e restituisce una riga per record. */
function leggi_csv($percorso)
{
    $righe = array();
    $fh = fopen($percorso, 'r');
    $intestazione = fgetcsv($fh, 0, ';');
    while (($campi = fgetcsv($fh, 0, ';')) !== false) {
        $righe[] = array_combine($intestazione, $campi);
    }
    fclose($fh);
    return $righe;
}

/** Pulisce un testo inserito dall'utente. */
function pulisci($testo)
{
    if (get_magic_quotes_gpc()) {
        $testo = stripslashes($testo);
    }
    return trim($testo);
}

/** "mario rossi" -> "Mario Rossi" */
function nome_proprio($nome)
{
    return preg_replace('/\b([a-z])/e', 'strtoupper("$1")', strtr($nome, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz"));
}

/** Data ISO (aaaa-mm-gg) in timestamp. */
function data_ts($iso)
{
    list($a, $m, $g) = split('-', $iso);
    return mktime(12, 0, 0, $m, $g, $a, -1);
}
