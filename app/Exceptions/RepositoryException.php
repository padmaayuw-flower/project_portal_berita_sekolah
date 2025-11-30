<?php

namespace App\Exceptions;

use Exception;

/**
 * RepositoryException represents errors that occur during repository operations.
 * 
 * This exception is thrown when repository layer operations fail, providing
 * structured error information for better error handling and debugging.
 * 
 * @package App\Exceptions
 */
class RepositoryException extends Exception
{
    /**
     * The error code associated with the exception.
     * 
     * @var string
     */
    protected $errorCode;

    /**
     * The model name associated with the exception.
     * 
     * @var string
     */
    protected $model;

    /**
     * Create a new RepositoryException instance.
     *
     * @param string $message The exception message
     * @param string $model The model name
     * @param string $errorCode The error code
     * @param int $code The exception code
     * @param Exception|null $previous The previous exception
     */
    public function __construct(
        string $message = "", 
        string $model = "", 
        string $errorCode = "", 
        int $code = 0, 
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->errorCode = $errorCode;
        $this->model = $model;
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
     * Get the model name.
     *
     * @return string The model name
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Get a string representation of the exception.
     *
     * @return string The string representation
     */
    public function __toString(): string
    {
        return __CLASS__ . ": [{$this->errorCode}] Model: {$this->model} - {$this->message}\n";
    }
}