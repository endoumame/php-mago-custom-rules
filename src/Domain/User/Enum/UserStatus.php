<?php

declare(strict_types=1);

namespace App\Domain\User\Enum;

enum UserStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Suspended = 'suspended';
}
