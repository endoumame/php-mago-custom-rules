<?php

declare(strict_types=1);

namespace App\Domain\User\Exception;

use App\Domain\User\ValueObject\UserId;

final class UserNotFoundException extends \RuntimeException
{
    public static function withId(UserId $id): self
    {
        return new self('User not found: ' . $id->value());
    }
}
