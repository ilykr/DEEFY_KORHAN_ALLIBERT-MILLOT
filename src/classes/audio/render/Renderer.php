<?php

declare(strict_types=1);

namespace iutnc\deefy\audio\render;

interface Renderer {

    public const COMPACT = 1;
    public const LONG = 2;

    function render(int $selector): string;
}