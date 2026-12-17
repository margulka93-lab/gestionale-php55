<?php
$q = parametro($_GET, 'q');
$ordina = parametro($_GET, 'ordina', 'codice');
$colonne = array('codice' => 'Codice', 'descrizione' => 'Descrizione', 'prezzo' => 'Prezzo', 'giacenza' => 'Giacenza');
if (!isset($colonne[$ordina])) {
    $ordina = 'codice';
}
$articoli = iterator_to_array($app->magazzino()->tutti());
if ($q != '') {
    $articoli = array_intersect_key($articoli, array_flip(Match::cerca($app->magazzino(), $q)));
}
usort($articoli, create_function('$a, $b', 'return $a->' . $ordina . ' > $b->' . $ordina . ' ? 1 : -1;'));
?>
<form class="scheda" method="get">
  <input type="hidden" name="pagina" value="catalogo">
  <input type="hidden" name="ordina" value="<?php echo h($ordina); ?>">
  <label for="q">Cerca nella descrizione</label>
  <input id="q" name="q" value="<?php echo h($q); ?>">
  <button>Cerca</button>
</form>
<div class="scheda">
<p>Articoli trovati: <?php echo count($articoli); ?></p>
<table>
<tr>
<?php foreach ($colonne as $chiave => $titolo) { ?>
<th scope="col"><a href="?pagina=catalogo&amp;ordina=<?php echo $chiave; ?>&amp;q=<?php echo h(urlencode($q)); ?>"><?php echo $titolo; ?></a></th>
<?php } ?>
<th scope="col">Stato</th>
</tr>
<?php foreach ($articoli as $a) { ?>
<tr>
<td><?php echo h($a->codice); ?></td>
<td><?php echo h($a->descrizione); ?></td>
<td class="num"><?php echo euro($a->prezzo); ?></td>
<td class="num"><?php echo (int) $a->giacenza; ?></td>
<td><?php echo $a->sottoScorta() ? 'Da riordinare' : 'Disponibile'; ?></td>
</tr>
<?php } ?>
</table>
</div>
