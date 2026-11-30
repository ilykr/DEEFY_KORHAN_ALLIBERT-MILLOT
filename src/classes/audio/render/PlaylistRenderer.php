<?php

namespace iutnc\deefy\audio\render;

use iutnc\deefy\audio\lists\AudioList;

class PlaylistRenderer implements Renderer {

    protected AudioList $al;

    public function __construct(AudioList $al) {
        $this->al = $al;
    }

    public function render(int $selector = 1): string {

    return "<a href='?action=playlist&id={$this->al->__get("id")}'>
            {$this->al->__get("nom")}
            </a> - {$this->al->__get("nb")} pistes pour une durée de {$this->al->__get("dureeT")}s :
            <br>
            ";
}
}