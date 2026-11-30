<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\render;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\exception\InvalidPropertyNameException;

class PodcastTrackRenderer extends AudioTrackRenderer {

    public function __construct(PodcastTrack $pt) {
        parent::__construct($pt);
    }

    /**
     * @throws InvalidPropertyNameException
     */
    public function compact() {
        $res = "<p>{$this->track->__get("titre")} </p> <br>";
        return $res;
    }

    /**
     * @throws InvalidPropertyNameException
     */
    public function long() {
        $res = "<p>{$this->track->__get("titre")}</p>";
        $res .= "<audio controls src=\"{$this->track->__get("audio")}\"></audio>";
        return $res;
    }
}