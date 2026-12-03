<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(mixed $data = null, string $msg = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => $code,
            'msg'    => $msg,
            'data'   => $data,
        ], $code);
    }

    public static function error(string $msg = 'Error', int $code = 400, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'status' => $code,
            'msg'    => $msg,
            'errors' => $errors,
        ], $code);
    }
}