<?php
/** Copia il catalogo su MySQL (estensione mysql_*, rimossa in PHP 7). */
class DbRepository
{
    private $link;

    function DbRepository()
    {
        $this->link = mysql_connect(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'));
        if (!$this->link) {
            die("Connessione fallita: " . mysql_error() . "\n");
        }
        mysql_select_db(getenv('DB_NAME'), $this->link) or die(mysql_error() . "\n");
        mysql_set_charset('utf8', $this->link);
    }

    function salva($articoli)
    {
        mysql_query('CREATE TABLE IF NOT EXISTS articoli (codice VARCHAR(10) PRIMARY KEY,
            descrizione VARCHAR(100), prezzo DECIMAL(10,2), giacenza INT)', $this->link);
        foreach ($articoli as $a) {
            $sql = sprintf("REPLACE INTO articoli VALUES ('%s', '%s', %F, %d)",
                mysql_real_escape_string($a->codice, $this->link),
                mysql_real_escape_string($a->descrizione, $this->link),
                $a->prezzo, $a->giacenza);
            mysql_query($sql, $this->link) or die(mysql_error($this->link) . "\n");
        }
    }

    function cercaPerPrefisso($prefisso)
    {
        $sql = "SELECT codice, descrizione, prezzo, giacenza FROM articoli WHERE codice LIKE '"
            . mysql_real_escape_string($prefisso, $this->link) . "%' ORDER BY codice";
        $ris = mysql_query($sql, $this->link);
        $righe = array();
        while ($riga = mysql_fetch_assoc($ris)) {
            $righe[] = $riga;
        }
        mysql_free_result($ris);
        return $righe;
    }
}
