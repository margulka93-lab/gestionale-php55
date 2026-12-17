<?php
class Articolo
{
    var $codice;
    var $descrizione;
    var $prezzo;
    var $giacenza;
    var $scorta_minima;

    function Articolo($dati)
    {
        foreach ($dati as $campo => $valore) {
            $this->$campo = $valore;
        }
        $this->prezzo = (real) $this->prezzo;
    }

    /** Parte del codice prima del trattino. */
    function famiglia()
    {
        $pos = strpos($this->codice, 45); // 45 = trattino
        return $pos === false ? 'VARIE' : substr($this->codice, 0, $pos);
    }

    function codiceValido()
    {
        return ereg('^[A-Z]{3}-[0-9]{3}$', $this->codice) !== false;
    }

    function iniziale()
    {
        return $this->descrizione{0};
    }

    function sottoScorta()
    {
        return $this->giacenza < $this->scorta_minima;
    }
}
