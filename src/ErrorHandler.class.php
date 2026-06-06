<?php

class ErrorHandler {

    public static function handlerException(Throwable $exception){
        // indicates that there is an error in the server
        // 500 means the server error is happening
        http_response_code(500);
        echo json_encode([
            'code' => $exception->getCode(),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ]);
    }

    public static function handleError(
            int $errno,
            string $errstr,
            string $errfile,
            int $errline      ): bool
        {
            throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
        }
    
}