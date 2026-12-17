<?php
/** Ricerca di articoli per testo libero. */
class Match
{
    public static function cerca(Magazzino $magazzino, $termine)
    {
        $trovati = array();
        foreach ($magazzino->tutti() as $codice => $articolo) {
            if (eregi($termine, $articolo->descrizione)) {
                $trovati[] = $codice;
            }
        }
        return $trovati;
    }
}
