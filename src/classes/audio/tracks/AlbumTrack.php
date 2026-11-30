<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

class AlbumTrack extends AudioTrack {

    protected string $album;
    protected int $annee;
    protected int $numero;

    protected string $artiste;

    public function __construct(string $titre,
                                string $album,
                                int $numero,
                                string $audio) {
        parent::__construct($titre,$audio);
        $this->album = $album;
        $this->numero = $numero;
    }

    public function __toString() : string {
        return json_encode(get_object_vars($this));
    }

    public function setAnnee(int $annee) {
        $this->annee = $annee;
    }

    public function setAuteur(string $artiste) : void {
        $this->artiste = $artiste;
    }

}