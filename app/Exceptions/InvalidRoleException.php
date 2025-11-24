<?php

namespace App\Exceptions;

use Exception;

class InvalidRoleException extends Exception
{
    protected $message = 'Role tidak dikenali, hubungi admin.';
}
