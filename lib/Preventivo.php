<?php
/** Calcolo di un preventivo a partire dai dati del modulo web. */
class Preventivo
{
    var $magazzino;
    var $fatturazione;

    function Preventivo($magazzino, $fatturazione)
    {
        $this->magazzino = $magazzino;
        $this->fatturazione = $fatturazione;
    }

    /** Restituisce array('errore' => ...) oppure le voci del preventivo. */
    function calcola($cliente, $codice, $quantita)
    {
        $articolo = $this->magazzino->trova($codice);
        if ($articolo === null || $this->fatturazione->cliente($cliente) === null) {
            return array('errore' => 'Scegli un cliente e un articolo.');
        }
        if ($quantita == 0) {
            return array('errore' => 'Quantità non valida.');
        }
        if ($quantita > $articolo->giacenza) {
            return array('errore' => 'Disponibili solo ' . $articolo->giacenza . ' pezzi.');
        }
        $imponibile = $articolo->prezzo * $quantita;
        $netto = $this->fatturazione->scontato($imponibile, $cliente);
        $spese = $this->fatturazione->spedizione($netto, 'standard');
        $iva = Fatturazione::iva($netto + $spese);
        return array(
            'Imponibile' => euro($imponibile),
            'Condizioni' => $this->fatturazione->descriviSconto($cliente),
            'Scontato'   => euro($netto),
            'Spedizione' => euro($spese),
            'IVA 22%'    => euro($iva),
            'Totale'     => euro($netto + $spese + $iva),
        );
    }
}
