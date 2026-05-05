<?php
namespace App\Helpers;

class ApiResponse
{
    // HTTP status code constants we use across controllers
    public const HTTP_OK            = 200;
    public const HTTP_CREATED       = 201;
    public const HTTP_NOT_FOUND     = 404;
    public const HTTP_UNPROCESSABLE = 422;
    public const HTTP_SERVER_ERROR  = 500;

    public static function success($data = null, string $message = 'OK', int $code = self::HTTP_OK)
    {
        return response()->json([
            'status'  => 'success',
            'code'    => $code,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    public static function created($data = null, string $message = 'Created')
    {
        return self::success($data, $message, self::HTTP_CREATED);
    }

    public static function validation(array $errors, string $message = 'Validation Error', int $code = self::HTTP_UNPROCESSABLE)
    {
        return response()->json([
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    public static function notFound(string $message = 'Not Found')
    {
        return response()->json([
            'status'  => 'error',
            'code'    => self::HTTP_NOT_FOUND,
            'message' => $message,
        ], self::HTTP_NOT_FOUND);
    }

    public static function error(string $message = 'Server Error', int $code = self::HTTP_SERVER_ERROR, $errors = null)
    {
        $payload = [
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
        ];

        if (! is_null($errors)) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $code);
    }
}
