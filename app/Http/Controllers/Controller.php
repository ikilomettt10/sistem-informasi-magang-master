<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use RuntimeException;
use Throwable;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function successResponse($message = '', $data = [])
    {
        return response()->json(array_merge([
            'status' => 'success',
            'message' => $message,
        ], $data));
    }

    public function errorResponse($status = 400, $message = '', $data = [])
    {
        return response()->json(array_merge([
            'status' => 'fail',
            'message' => $message,
        ], $data), $status);
    }

    public function exceptionResponse(Exception $e)
    {
        if ($e instanceof QueryException && (string) $e->getCode() === '23000') {
            report($e);

            return response()->json([
                'status' => 'fail',
                'message' => 'Data tidak dapat dihapus karena masih digunakan di data lain',
            ], 500);
        }

        return response()->json([
            'status' => 'fail',
            'message' => $this->safeErrorMessage($e, 'Server error'),
        ], 500);
    }

    protected function safeErrorMessage(Throwable $e, string $fallback = 'Terjadi kesalahan. Silakan coba lagi.'): string
    {
        report($e);

        if ($e instanceof RuntimeException) {
            return $e->getMessage() ?: $fallback;
        }

        if (config('app.debug')) {
            return $e->getMessage() ?: $fallback;
        }

        return $fallback;
    }
}
