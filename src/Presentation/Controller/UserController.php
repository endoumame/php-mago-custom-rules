<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\UseCase\RegisterUserUseCase;

final class UserController
{
    public function __construct(
        private readonly RegisterUserUseCase $registerUserUseCase,
    ) {
    }

    public function register(string $id, string $email): void
    {
        $this->registerUserUseCase->execute($id, $email);
    }
}
