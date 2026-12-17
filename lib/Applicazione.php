<?php
class Applicazione
{
    private $dir;
    private $magazzino;
    private $ordini;
    private $fatturazione;

    public function Applicazione($dir)
    {
        $this->dir = $dir;
        $this->magazzino = new Magazzino($dir . '/articoli.csv');
        $this->ordini = Ordine::carica($dir . '/ordini.txt');
        $this->fatturazione = new Fatturazione($dir . '/clienti.csv');
    }

    public function magazzino() { return $this->magazzino; }

    public function fatturazione() { return $this->fatturazione; }

    public function catalogo()
    {
        echo "== CATALOGO ==\n";
        foreach ($this->magazzino->tutti() as $a) {
            printf("%-8s %s %-26s %14s giac. %3d  fam. %-5s %s\n",
                $a->codice, $a->iniziale(), $a->descrizione, euro($a->prezzo), $a->giacenza,
                $a->famiglia(), $a->codiceValido() ? 'OK' : 'CODICE NON STANDARD');
        }
        echo "Codici: " . implode($this->magazzino->codici(), ', ') . "\n";
        echo "Ricerca 'cavo': " . implode(', ', Match::cerca($this->magazzino, 'cavo')) . "\n";
    }

    public function ordini()
    {
        echo "== EVASIONE ORDINI ==\n";
        foreach ($this->ordini as $o) {
            $cliente = $this->fatturazione->cliente($o->cliente);
            echo "Ordine {$o->numero} del " . $this->fatturazione->formatta('d/m/Y', $o->data)
                . " - " . nome_proprio($cliente['nome']) . " (note: " . $o->numeroNote() . ")\n";
            foreach ($o->righe as $r) {
                $esito = $this->magazzino->preleva($r['codice'], $r['qta']) ? 'evaso' : 'NON DISPONIBILE';
                echo "  {$r['codice']} x {$r['qta']}: $esito\n";
            }
        }
        echo "Disponibilita' prevista CAV-001: "
            . $this->magazzino->disponibilitaPrevista('CAV-001', '50 pz') . "\n";

        // Coda di riordino: articoli sotto scorta
        $coda = array();
        foreach ($this->magazzino->tutti() as $a) {
            if ($a->sottoScorta()) {
                $coda[] = $a->codice;
            }
        }
        echo "Da riordinare: " . implode(', ', $coda) . "\n";

        $priorita = array();
        list($priorita[], $priorita[]) = array('clienti PA', 'clienti privati');
        echo "Priorita' di consegna: " . implode(' > ', $priorita) . "\n";
    }

    public function fatture()
    {
        echo "== FATTURE ==\n";
        $numero = 0;
        foreach ($this->ordini as $o) {
            $numero++;
            $imponibile = $o->imponibile($this->magazzino);
            $netto = $this->fatturazione->scontato($imponibile, $o->cliente);
            $spese = $this->fatturazione->spedizione($netto, $o->stato);
            $iva = Fatturazione::iva($netto + $spese);
            $cliente = $this->fatturazione->cliente($o->cliente);
            echo "Fattura $numero/2026 - " . utf8_decode_sicuro($cliente['nome']) . "\n";
            echo "  Scadenza:    " . strftime('%d %B %Y', strtotime('+30 days', data_ts($o->data))) . "\n";
            echo "  Condizioni:  " . $this->fatturazione->descriviSconto($o->cliente) . "\n";
            echo "  Imponibile:  " . euro($imponibile) . "\n";
            echo "  Scontato:    " . euro($netto) . "\n";
            echo "  Spedizione:  " . euro($spese) . " ({$o->stato})\n";
            echo "  IVA 22%:     " . euro($iva) . "\n";
            echo "  TOTALE:      " . euro($netto + $spese + $iva) . "\n";
        }
    }

    public function report()
    {
        $r = new Report($this->magazzino, $this->ordini);
        $r->stampa();
    }

    public function syncDb()
    {
        $db = new DbRepository();
        $db->salva($this->magazzino->tutti());
        echo "== SINCRONIZZAZIONE DB ==\n";
        foreach ($db->cercaPerPrefisso('CAV') as $r) {
            echo implode(' | ', $r) . "\n";
        }
    }

    public function export()
    {
        $r = new Report($this->magazzino, $this->ordini);
        echo $r->json() . "\n";
        echo $r->html($this->fatturazione);
        $c = $this->magazzino->tutti();
        $copia = unserialize(serialize($c));
        echo "<!-- articoli serializzati e riletti: " . count($copia) . " -->\n";
    }
}

function utf8_decode_sicuro($testo)
{
    // I nomi arrivano da un vecchio export: andata e ritorno ISO-8859-1
    return utf8_encode(utf8_decode($testo));
}
