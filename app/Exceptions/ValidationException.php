<?php

namespace App\Exceptions;

use Exception;

/**
 * ValidationException represents errors that occur during data validation.
 * 
 * This exception is thrown when validation rules fail, providing detailed
 * information about validation errors for better error reporting.
 * 
 * @package App\Exceptions
 */
class ValidationException extends Exception
{
    /**
     * The validation errors.
     * 
     * @var array
     */
    protected $errors;

    /**
     * Create a new ValidationException instance.
     *
     * @param string $message The exception message
     * @param array $errors The validation errors
     * @param int $code The exception code
     * @param Exception|null $previous The previous exception
     */
    public function __construct(
        string $message = "", 
        array $errors = [], 
        int $code = 0, 
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    /**
     * Get the validation errors.
     *
     * @return array The validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get a string representation of the exception.
     *
     * @return string The string representation
     */
    public function __toString(): string
    {
        $errorsString = json_encode($this->errors);
        return __CLASS__ . ": {$this->message} - Errors: {$errorsString}\n";
    }
}