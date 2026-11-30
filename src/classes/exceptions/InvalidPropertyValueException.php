<?php

declare(strict_types=1);

namespace iutnc\deefy\exception;

use Exception;

class InvalidPropertyValueException extends Exception {
    public function __construct(string $attrname, int $value) {
        parent::__construct("invalid value for property {$attrname} : {$value}");
    }
}