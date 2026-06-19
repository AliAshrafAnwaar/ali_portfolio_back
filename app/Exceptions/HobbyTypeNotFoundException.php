<?php

namespace App\Exceptions;

class HobbyTypeNotFoundException extends NotFoundException
{
    public function __construct()
    {
        parent::__construct('Hobby type');
    }
}
