<?php

declare (strict_types=1);

namespace iutnc\deefy\exceptions; 

use Exception;

class DispatcherException extends Exception
{

    /**
     * @param string $string
     */
    public function __construct(string $string) {
        parent::__construct($string);
    }
}