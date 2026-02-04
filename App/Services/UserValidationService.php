<?php
namespace App\Services;

use App\Core\Contracts\ValidatorInterface;
use App\Enums\UserPosition;

class UserValidationService implements ValidatorInterface
{

    public function validate(array $data): array
    {
        $errors = [];
        $validPositions = UserPosition::values();

        $fullName = $data['full_name'] ?? '';

        if (empty($fullName) || strlen($fullName) < 3 || strlen($fullName) >= 255) {
            $errors[] = "Ім'я і прізвище повинні бути більше ніж 3 символи й меньше ніж 255.";
        }

        if (empty($data['position']) || !in_array($data['position'], $validPositions)) {
            $errors[] = "Вибрана посада відсутня.";
        }

        return $errors;
    }

    public function sanitize(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = trim(strip_tags($value));
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
