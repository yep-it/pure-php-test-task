<?php

namespace App\Core\Contracts;

interface ValidatorInterface
{

    public function validate(array $data): array;

    public function sanitize(array $data): array;
}
