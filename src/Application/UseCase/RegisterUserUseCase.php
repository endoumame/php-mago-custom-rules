<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Domain\User\Entity\User;
use App\Domain\User\Enum\UserStatus;
use App\Domain\User\Repository\UserRepository;
use App\Domain\User\ValueObject\UserEmail;
use App\Domain\User\ValueObject\UserId;

final class RegisterUserUseCase
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {
    }

    public function execute(string $id, string $email): void
    {
        $userId = new UserId($id);
        $userEmail = new UserEmail($email);

        $user = new User($userId, $userEmail, UserStatus::Active);

        $this->userRepository->save($user);
    }
}
