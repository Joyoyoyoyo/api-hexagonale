<?php

namespace App\Domain\Exception;

use Exception;

class DuplicateSlugException extends Exception
{
    public function __construct(string $slug)
    {
        parent::__construct("Le slug '$slug' est déjà utilisé par un autre magasin.");
    }
}