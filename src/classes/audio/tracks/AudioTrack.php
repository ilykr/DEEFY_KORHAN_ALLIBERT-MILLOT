<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

use iutnc\deefy\exception\InvalidPropertyNameException;
use iutnc\deefy\exception\InvalidPropertyValueException;

class AudioTrack {
    protected string $titre;
    protected string $genre;
    protected int $duree = 0;
    protected string $audio;

    public function __construct(string $titre,
                                string $audio) {
        $this->titre = $titre;
        $this->audio = $audio;
    }

    public function setGenre(string $genre) :void  {
        $this->genre = $genre;
    }

    /**
     * @throws InvalidPropertyValueException
     */
    public function setDuree(int $duree) : void {
        if ($duree < 0) {
            throw new InvalidPropertyValueException("duree", $duree);
        }
        $this->duree = $duree;
    }

    /**
     * @throws InvalidPropertyNameException
     */
    public function __get(string $attrname) : mixed {
        if (!property_exists($this, $attrname)) {
            throw new InvalidPropertyNameException($attrname);
        }
            return $this->$attrname;
    }
}