<?php

namespace App;

use Symfony\Component\Validator\Validator\ValidatorInterface;

class Demo
{
    // injection de dépendances
    public function __construct(private ValidatorInterface $validator, private string $key) // Constructor property promotion
    {

    }
}

