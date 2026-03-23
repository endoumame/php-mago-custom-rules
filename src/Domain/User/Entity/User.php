<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use App\Domain\User\ValueObject\UserId;
use App\Domain\User\ValueObject\UserEmail;
use App\Domain\User\Enum\UserStatus;

readonly class User
{
    public function __construct(
        private UserId $id,
        private UserEmail $email,
        private UserStatus $status,
    ) {
    }

    public function id(): UserId
    {
        return $this->id;
    }

    public function email(): UserEmail
    {
        return $this->email;
    }

    public function status(): UserStatus
    {
        return $this->status;
    }
}
