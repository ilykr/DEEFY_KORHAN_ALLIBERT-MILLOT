<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\lists;

use Exception;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\exception\InvalidPropertyNameException;

class AudioList {

    protected string $nom;
    protected int $nb = 0;
    protected int $dureeT = 0;
    protected array $pistes;

    public function __construct(string $nom, array $pistes = []) {
        $this->nom = $nom;
        $this->pistes = $pistes;
        $this->nb = count($pistes);
        foreach ($pistes as $piste) {
            $this->dureeT += $piste->duree;
        }
    }

    public function __get(string $attrname)
    {
        return $this->$attrname;
    }
}