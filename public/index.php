<?php
/** Interfaccia web. Avvio: php -S localhost:8000 -t public */
error_reporting(getenv('GESTIONALE_STRICT') ? -1 : E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', '1');
date_default_timezone_set('Europe/Rome');

require dirname(__FILE__) . '/../lib/bootstrap.php';

function h($testo)
{
    return htmlspecialchars($testo);
}

function parametro($origine, $nome, $predefinito = '')
{
    return isset($origine[$nome]) ? pulisci($origine[$nome]) : $predefinito;
}

header('Content-Type: text/html; charset=utf-8');

$app = new Applicazione(dirname(__FILE__) . '/../data');
$pagine = array('catalogo' => 'Catalogo', 'preventivo' => 'Preventivo', 'ordini' => 'Ordini',
    'fatture' => 'Fatture', 'report' => 'Report');
$pagina = parametro($_GET, 'pagina', 'catalogo');
if (!isset($pagine[$pagina])) {
    $pagina = 'catalogo';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $pagine[$pagina]; ?> - Gestionale ordini</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;700&amp;family=Barlow+Condensed:wght@700&amp;family=JetBrains+Mono&amp;display=swap">
<link rel="stylesheet" href="stile.css">
</head>
<body>
<header><div class="contenitore">
<p class="marchio">Gestionale ordini</p>
<nav aria-label="Sezioni">
<?php foreach ($pagine as $chiave => $titolo) { ?>
<a href="?pagina=<?php echo $chiave; ?>"<?php echo $chiave == $pagina ? ' aria-current="page"' : ''; ?>><?php echo $titolo; ?></a>
<?php } ?>
</nav>
</div></header>
<main class="contenitore">
<h1><?php echo $pagine[$pagina]; ?></h1>
<?php require dirname(__FILE__) . '/../viste/' . $pagina . '.php'; ?>
<pre class="anomalie"><?php ob_start(); stampa_anomalie(); echo h(ob_get_clean()); ?></pre>
</main>
</body>
</html>
