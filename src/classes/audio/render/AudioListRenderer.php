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

        $pistes .= "
            <strong>{$track->__get('titre')}</strong><br>

            <audio controls>
                <source src='../audio/{$track->__get('audio')}' type='audio/mpeg'>
            </audio>

            <br><br>
        ";
    }

    return "<a href='?action=playlist&id={$this->al->__get("id")}'>
            {$this->al->__get("nom")}
            </a> - {$this->al->__get("nb")} pistes pour une durée de {$this->al->__get("dureeT")}s :
            <br>
            $pistes";
}
}