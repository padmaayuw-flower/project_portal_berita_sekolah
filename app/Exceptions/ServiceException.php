<?php

namespace App\Exceptions;

use Exception;

/**
 * ServiceException represents errors that occur during service operations.
 * 
 * This exception is thrown when service layer operations fail, providing
 * structured error information for better error handling and debugging.
 * 
 * @package App\Exceptions
 */
class ServiceException extends Exception
{
    /**
     * The error code associated with the exception.
     * 
     * @var string
     */
    protected $errorCode;

    /**
     * Create a new ServiceException instance.
     *
     * @param string $message The exception message
     * @param string $errorCode The error code
     * @param int $code The exception code
     * @param Exception|null $previous The previous exception
     */
    public function __construct(
        string $message = "", 
        string $errorCode = "", 
        int $code = 0, 
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->errorCode = $errorCode;
    }

    /**
     * Get the error code.
     *
     * @return string The error code
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Get a string representation of the exception.
     *
     * @return string The string representation
     */
    public function __toString(): string
    {
        return __CLASS__ . ": [{$this->errorCode}]: {$this->message}\n";
    }
}