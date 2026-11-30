<?php

namespace iutnc\deefy\audio\lists;

use Exception;
use iutnc\deefy\audio\tracks\AudioTrack;

class Playlist extends AudioList {

    public function __construct(string $nom, int $id, array $pistes = []) {
        parent::__construct($nom, $id,$pistes);
    }

    function add_track(AudioTrack $piste): void
    {
        $this->pistes[] = $piste;
        $this->dureeT += $piste->duree;
        $this->nb = count($this->pistes);
    }

    function add_tracks(array $list): void
    {
        foreach ($list as $piste) {
            $existe = false;
            foreach ($this->pistes as $pisteRef) {
                if ($pisteRef->titre === $piste->titre) {
                    if ($pisteRef->artiste === $piste->artiste) {
                        $existe = true;
                        return;
                    }
                }
            }

            if (!$existe) {
                $this->add_track($piste);
            } else {
                echo "La piste existe déjà dans la playlist";
            }
        }
    }

    /**
     * @throws Exception
     */
    function remove_track(int $indice): void
    {
        $d = $this->pistes[$indice]->duree;
        if ($indice >= 0 && $indice < $this->nb) {
            unset($this->pistes[$indice]);
            $this->dureeT -= $d;
            $this->nb = count($this->pistes);
            $this->pistes = array_values($this->pistes);
        } else {
            throw new Exception("l'index de la piste n'existe pas");
        }
    }
}