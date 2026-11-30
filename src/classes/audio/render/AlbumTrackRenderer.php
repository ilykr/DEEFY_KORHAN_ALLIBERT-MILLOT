<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\render;

use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\exception\InvalidPropertyNameException;

class AlbumTrackRenderer extends AudioTrackRenderer {

    public function __construct(AlbumTrack $at) {
        parent::__construct($at);
    }

    /**
     * @throws InvalidPropertyNameException
     */
    public function compact() {
        return "<p>{$this->track->__get("numero")} - {$this->track->__get("titre")} (from {$this->track->__get("album")})</p> <br>";
    }

    /**
     * @throws InvalidPropertyNameException
     */
    public function long() {
        $res = "<p>{$this->track->__get("numero")} - {$this->track->__get("titre")} (from {$this->track->__get("album")})</p>";
        $res .= "<audio controls src=\"{$this->track->__get("audio")}\"></audio>";
        return $res;
    }

}