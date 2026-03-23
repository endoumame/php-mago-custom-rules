<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\User\Entity\User;
use App\Domain\User\Repository\UserRepository;
use App\Domain\User\ValueObject\UserId;

final class DoctrineUserRepository implements UserRepository
{
    public function findById(UserId $id): ?User
    {
        // Doctrine implementation
        return null;
    }

    public function save(User $user): void
    {
        // Doctrine implementation
    }

    public function delete(UserId $id): void
    {
        // Doctrine implementation
    }
}
