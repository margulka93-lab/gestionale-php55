<?php
class Fatturazione
{
    const IVA = 22;

    private $clienti = array();

    public function __construct($percorso)
    {
        foreach (leggi_csv($percorso) as $riga) {
            $this->clienti[$riga['id']] = $riga;
        }
    }

    public function cliente($id) { return isset($this->clienti[$id]) ? $this->clienti[$id] : null; }

    public function clienti() { return $this->clienti; }

    public function descriviSconto($id)
    {
        $sconto = $this->clienti[$id]['sconto'];
        if ($sconto == 0) {
            return 'listino';
        }
        return 'riservato ' . $sconto . '%';
    }

    public function scontato($imponibile, $id)
    {
        $sconto = $this->clienti[$id]['sconto'];
        if ($sconto == 0) {
            return $imponibile;
        }
        return $imponibile - ($imponibile * $sconto / 100);
    }

    public static function iva($importo)
    {
        return round($importo * self::IVA / 100, 2);
    }

    public function formatta($formato = 'd/m/Y', $iso)
    {
        return date($formato, data_ts($iso));
    }

    /** Spese di spedizione in base allo stato e al totale. */
    public function spedizione($totale, $stato, Ordine $ordine = null)
    {
        switch ($stato) {
            case 'ritiro':
                return 0;
            case 'urgente':
                if ($totale > 500) {
                    continue;
                }
                return 25;
            default:
                return $totale > 500 ? 0 : 12.5;
        }
        return 15;
    }
}
