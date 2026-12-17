<?php
class Ordine
{
    public $numero;
    public $cliente;
    public $data;
    public $stato;
    public $righe = array();
    public $note = null;

    public function __construct($numero, $cliente, $data, $stato)
    {
        $this->numero = $numero;
        $this->cliente = $cliente;
        $this->data = $data;
        $this->stato = $stato;
    }

    /** Legge il file ordini: numero|cliente|data|stato|COD:qta,COD:qta|note */
    public static function carica($percorso)
    {
        $ordini = array();
        foreach (file($percorso, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
            $campi = explode('|', $linea);
            $o = new Ordine($campi[0], $campi[1], $campi[2], $campi[3]);
            foreach (split(',', $campi[4]) as $voce) {
                list($codice, $qta) = explode(':', $voce);
                $o->righe[] = array('codice' => $codice, 'qta' => (int) $qta);
            }
            if (isset($campi[5])) {
                $o->note = array_map('pulisci', explode('/', $campi[5]));
            }
            $ordini[] = $o;
        }
        return $ordini;
    }

    public function numeroNote()
    {
        return count($this->note);
    }

    public function imponibile(Magazzino $magazzino)
    {
        $totale = 0;
        while (list(, $riga) = each($this->righe)) {
            $totale += $magazzino->trova($riga['codice'])->prezzo * $riga['qta'];
        }
        reset($this->righe);
        return $totale;
    }
}
