<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

class PodcastTrack extends AudioTrack {

    protected string $date;
    protected string $auteur;

    public function __construct(string $titre,string $audio) {
        parent::__construct($titre,$audio);
    }

    public function __toString() : string {
        return json_encode(get_object_vars($this));
    }

    public function setDate(string $date) {
        $this->date = $date;
    }
}