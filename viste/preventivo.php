<?php
$scelto = array('cliente' => '', 'codice' => '', 'quantita' => '1');
$inviato = $_SERVER['REQUEST_METHOD'] == 'POST';
if ($inviato) {
    while (list($campo, $valore) = each($_POST)) {
        $scelto[$campo] = pulisci($valore);
    }
}
?>
<form class="scheda" method="post" action="?pagina=preventivo">
  <label for="cliente">Cliente</label>
  <select id="cliente" name="cliente">
<?php foreach ($app->fatturazione()->clienti() as $id => $c) { ?>
    <option value="<?php echo h($id); ?>"<?php echo $id == $scelto['cliente'] ? ' selected' : ''; ?>><?php echo h(nome_proprio($c['nome'])); ?></option>
<?php } ?>
  </select>
  <label for="codice">Articolo</label>
  <select id="codice" name="codice">
<?php foreach ($app->magazzino()->tutti() as $codice => $a) { ?>
    <option value="<?php echo h($codice); ?>"<?php echo $codice == $scelto['codice'] ? ' selected' : ''; ?>><?php echo h($a->descrizione); ?></option>
<?php } ?>
  </select>
  <label for="quantita">Quantità</label>
  <input id="quantita" name="quantita" inputmode="numeric" value="<?php echo h($scelto['quantita']); ?>">
  <button>Calcola</button>
</form>
<?php
if ($inviato) {
    $preventivo = new Preventivo($app->magazzino(), $app->fatturazione());
    $esito = $preventivo->calcola($scelto['cliente'], $scelto['codice'], $scelto['quantita']);
    if (isset($esito['errore'])) {
        echo '<p class="errore" role="alert">' . h($esito['errore']) . "</p>\n";
    } else {
        echo "<div class=\"scheda\"><table>\n";
        foreach ($esito as $voce => $valore) {
            echo '<tr><th scope="row">' . h($voce) . '</th><td class="num">' . h($valore) . "</td></tr>\n";
        }
        echo "</table></div>\n";
    }
}
