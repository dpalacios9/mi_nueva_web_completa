<?php
class ImapLibrary {
    private $server = 'ssl://imap.gmail.com';
    private $port = 993;
    private $user;
    private $pass;

    public function __construct($user, $pass) {
        $this->user = $user;
        $this->pass = $pass;
    }

    public function obtenerFacturas() {
        $socket = fsockopen($this->server, $this->port, $errno, $errstr, 15);
        if (!$socket) return [];

        fgets($socket);
        fwrite($socket, "A1 LOGIN {$this->user} {$this->pass}\r\n");
        $res = fgets($socket);
        if (strpos($res, 'OK') === false) return [];

        fwrite($socket, "A2 SELECT INBOX\r\n");
        while ($line = fgets($socket)) { if (strpos($line, 'A2 OK') !== false) break; }

        // Buscamos cualquier remitente que diga "Pagaste" o "Factura"
        fwrite($socket, "A3 SEARCH UNSEEN OR TEXT \"Pagaste\" TEXT \"Factura\"\r\n");
        $searchRes = fgets($socket);
        preg_match_all('/\d+/', $searchRes, $matches);
        
        $correos = [];
        foreach ($matches[0] as $id) {
            fwrite($socket, "A4 FETCH $id (BODY[TEXT])\r\n");
            $body = "";
            while ($line = fgets($socket)) {
                if (strpos($line, 'A4 OK') !== false) break;
                $body .= $line;
            }
            $correos[] = ['id' => $id, 'cuerpo' => $body];
        }
        fwrite($socket, "A5 LOGOUT\r\n");
        fclose($socket);
        return $correos;
    }
}