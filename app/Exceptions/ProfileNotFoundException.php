<?php

namespace App\Exceptions;

class ProfileNotFoundException extends NotFoundException
{
    public function __construct()
    {
        parent::__construct('Profile');
    }
}
