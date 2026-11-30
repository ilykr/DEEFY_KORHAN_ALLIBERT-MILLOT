<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\render;

use iutnc\deefy\audio\tracks\AudioTrack;

abstract class AudioTrackRenderer implements Renderer {

    protected AudioTrack $track;

    public function __construct(AudioTrack $track) {
        $this->track = $track;
    }

    public function render(int $selector): string {
        $res = "";
        switch($selector) {
            case Renderer::COMPACT:
                $res = $this->compact();
                break;
            case Renderer::LONG:
                $res = $this->long();
                break;
        }
        return $res;
    }

    public abstract function compact();

    public abstract function long();
}