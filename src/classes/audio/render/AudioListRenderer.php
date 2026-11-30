<?php

namespace iutnc\deefy\audio\render;

use iutnc\deefy\audio\lists\AudioList;

class AudioListRenderer implements Renderer {

    protected AudioList $al;

    public function __construct(AudioList $al) {
        $this->al = $al;
    }

    public function render(int $selector = 1): string {
        $pistes = "";
        foreach($this->al->__get("pistes") as $track) {
            $pistes .= "{$track->__get("numero")} - {$track->__get("titre")} (from {$track->__get("album")})</p>";
        }
        return "<p>{$this->al->__get("nom")} - {$this->al->__get("nb")} pistes pour une durée de {$this->al->__get("dureeT")}s : <br> {$pistes} <br> ";
    }
}