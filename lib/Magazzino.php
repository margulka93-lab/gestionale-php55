<?php
class Magazzino
{
    private $articoli;

    public function __construct($percorso)
    {
        $this->articoli = new Collezione();
        foreach (leggi_csv($percorso) as $riga) {
            $this->articoli[$riga['codice']] = new Articolo($riga);
        }
    }

    public function tutti() { return $this->articoli; }

    public function trova($codice) { return $this->articoli[$codice]; }

    public function codici()
    {
        $estrai = create_function('$a', 'return $a->codice;');
        return array_map($estrai, iterator_to_array($this->articoli));
    }

    /** Scarica la merce; restituisce false se non disponibile. */
    public function preleva($codice, $quantita)
    {
        $art = $this->trova($codice);
        if ($art === null || $art->giacenza < $quantita) {
            return false;
        }
        $art->giacenza -= $quantita;
        return true;
    }

    /** Giacenza piu' merce in arrivo (il campo puo' contenere l'unita' di misura). */
    public function disponibilitaPrevista($codice, $in_arrivo)
    {
        return $this->trova($codice)->giacenza + $in_arrivo;
    }
}
