<?php

declare(strict_types=1);

namespace iutnc\deefy\exception;

use Exception;

class InvalidPropertyNameException extends Exception {
    public function __construct(string $attrname) {
        parent::__construct("invalid property : {$attrname}");
    }
}