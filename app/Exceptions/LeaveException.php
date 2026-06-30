<?php

namespace App\Exceptions;

use \Exception;

class LeaveException extends Exception
{
    public $data = [];

    public function __construct($message, array $data = [])
    {
        $this->message = $message;
        $this->data = $data;
    }

    public static function datesOverlapped($dates)
    {
        throw new self("Your dates are overlapping with your exisintg leave dates", $dates);
    }

    public static function notPending($status)
    {
        throw new self("Leave already $status", ['status' => $status]);
    }
}