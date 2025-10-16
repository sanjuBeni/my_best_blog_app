<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ResponseHelper 
{

    public static function successResponse(int $statusCode = 200, string $message = '', array $data = []) : JsonResponse {

        return response()->json([
            'status' => true,
            'message' => $message,
            'data'  => $data
        ], $statusCode);

    }
    
    public static function errorResponse(int $statusCode = 400, string $message = '', mixed  $error = null) : JsonResponse {

        return response()->json([
            'status' => false,
            'message' => $message,
            'error'  => $error
        ], $statusCode);

    }
}