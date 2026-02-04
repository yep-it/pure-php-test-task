<?php
namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Services\UserValidationService;
use App\Core\Csrf;
use JetBrains\PhpStorm\NoReturn;
use Random\RandomException;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly UserValidationService $validator
    ) {
    }

    /**
     * @throws RandomException
     */
    public function index(): void
    {
        $csrfToken = Csrf::generate();
        $users = $this->userRepository->getAll();

        require __DIR__ . '/../Views/home.php';
    }

    #[NoReturn]
    public function store(): void
    {
        $this->handleJsonRequest(function ($data) {
            $data = $this->validator->sanitize($data);

            $errors = $this->validator->validate($data);
            if (!empty($errors)) {
                return ['success' => false, 'message' => implode(', ', $errors)];
            }

            $this->userRepository->create($data['full_name'], $data['position']);
            return ['success' => true, 'message' => 'Користувача успішно додано'];
        });
    }

    #[NoReturn]
    public function update(): void
    {
        $this->handleJsonRequest(function ($data) {
            if (empty($data['id'])) {
                return ['success' => false, 'message' => 'Не вказано ID користувача'];
            }

            $data = $this->validator->sanitize($data);

            $errors = $this->validator->validate($data);
            if (!empty($errors)) {
                return ['success' => false, 'message' => implode(', ', $errors)];
            }

            $this->userRepository->update((int) $data['id'], $data['full_name'], $data['position']);
            return ['success' => true, 'message' => 'Користувача успішно оновлено'];
        });
    }

    #[NoReturn]
    public function delete(): void
    {
        $this->handleJsonRequest(function ($data) {
            if (empty($data['id'])) {
                return ['success' => false, 'message' => 'Відсутній ID користувача'];
            }

            $this->userRepository->delete((int) $data['id']);
            return ['success' => true, 'message' => 'Користувача успішно видалено'];
        });
    }

    public function fetchTable(): void
    {
        $users = $this->userRepository->getAll();
        require __DIR__ . '/../Views/partials/users/users-table.php';
    }
}
