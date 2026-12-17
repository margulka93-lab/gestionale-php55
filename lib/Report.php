<?php
class Report
{
    private $magazzino;
    private $ordini;

    function Report($magazzino, $ordini)
    {
        $this->magazzino = $magazzino;
        $this->ordini = $ordini;
        $this->opzioni = array('campo' => 'numero');
    }

    private function perStato()
    {
        $gruppi = array();
        foreach ($this->ordini as $o) {
            if (!array_key_exists($o->stato, $gruppi)) {
                $gruppi[$o->stato] = array('n' => 0, 'valore' => 0);
            }
            $gruppi[$o->stato]['n']++;
            $gruppi[$o->stato]['valore'] += $o->imponibile($this->magazzino);
        }
        ksort($gruppi);
        return $gruppi;
    }

    function stampa()
    {
        echo "== REPORT ==\n";
        foreach ($this->perStato() as $stato => $g) {
            echo sprintf("%-10s ordini: %d  valore: %s", $stato, $g['n'], euro($g['valore'])) . "\n";
        }

        $campo = $this->opzioni;
        $numeri = array();
        foreach ($this->ordini as $o) {
            $numeri[] = $o->$campo['campo'];
        }
        echo "Ordini analizzati: " . implode(', ', $numeri) . "\n";
        foreach ($numeri as $n) {
            // scorre l'elenco
        }
        echo "Ultimo letto dal puntatore: " . var_export(current($numeri), true) . "\n";

        // Scontrino medio degli ordini annullati (possono essere zero)
        $annullati = 0;
        $valore = 0;
        foreach ($this->ordini as $o) {
            if ($o->stato == 'annullato') {
                $annullati++;
                $valore += $o->imponibile($this->magazzino);
            }
        }
        $media = @($valore / $annullati);
        echo "Media annullati: " . ($media === false ? 'n.d.' : euro($media)) . "\n";

        $listino = @file_get_contents(dirname(__FILE__) . '/../data/listino_speciale.txt');
        echo "Listino speciale: " . ($listino ? 'presente' : 'assente') . "\n";

        $titolo = null;
        echo "Lunghezza titolo: " . strlen($titolo) . "\n";

        $primo = $this->ordini[0];
        echo "Il primo ordine ha il campo note: "
            . (array_key_exists('note', $primo) ? 'si' : 'no') . "\n";
    }

    function json()
    {
        $sintesi = array();
        foreach ($this->perStato() as $stato => $g) {
            $sintesi[$stato] = array(
                'ordini' => $g['n'],
                'valore' => $g['valore'],
                'quota_media' => $g['valore'] / $g['n'],
            );
        }
        return json_encode($sintesi);
    }

    function html(Fatturazione $fatturazione)
    {
        $html = "<table>\n";
        foreach ($this->ordini as $o) {
            $cliente = $fatturazione->cliente($o->cliente);
            $html .= "<tr><td>{$o->numero}</td><td>"
                . htmlspecialchars(nome_proprio($cliente['nome'])) . "</td></tr>\n";
        }
        return $html . "</table>\n";
    }
}
