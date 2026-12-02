<?php
class Pilota {
    public int $id;
    public string $nome;
    public string $cognome;
    public string $nazionalita;
    public int $anno_nascita;
    public string $scuderia;

    public function __construct(array $dati) {
        $this->id           = (int) $dati['id'];
        $this->nome         = $dati['nome'];
        $this->cognome      = $dati['cognome'];
        $this->nazionalita  = $dati['nazionalita'];
        $this->anno_nascita = (int) $dati['anno_nascita'];
        $this->scuderia     = $dati['scuderia'];
    }

    public function nomeCompleto(): string {
        return $this->nome . ' ' . $this->cognome;
    }
}