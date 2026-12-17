<?php
/** Simula una richiesta web da riga di comando. Usato da run.php. */
$richieste = array(
    'web-catalogo'   => array(array(), null),
    'web-ricerca'    => array(array('q' => 'cavo', 'ordina' => 'prezzo'), null),
    'web-preventivo' => array(array('pagina' => 'preventivo'), array('cliente' => 'C1', 'codice' => 'ROU-020', 'quantita' => '3')),
    'web-errore'     => array(array('pagina' => 'preventivo'), array('cliente' => 'C2', 'codice' => 'CAV-002', 'quantita' => 'abc')),
    'web-fatture'    => array(array('pagina' => 'fatture'), null),
);
list($get, $post) = $richieste[$argv[1]];
$_GET = $get;
$_POST = $post === null ? array() : $post;
$_SERVER['REQUEST_METHOD'] = $post === null ? 'GET' : 'POST';
require dirname(__FILE__) . '/../public/index.php';
