<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Domain\User\Entity\User;
use App\Domain\User\ValueObject\UserId;

interface UserRepository
{
    public function findById(UserId $id): ?User;

    public function save(User $user): void;

    public function delete(UserId $id): void;
}
