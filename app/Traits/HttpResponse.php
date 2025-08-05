<?php
namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait HttpResponse
{
    public function success ( $data = null, $message = 'Berhasil', int $code = 200 ): JsonResponse{
        return response()->json([
            'status' => 'Berhasil',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function error(string $message = 'Ada sesuatu yang salah', int $code = 500, $data = null,): JsonResponse{
        return response()->json([
            'status' =>'Gagal',
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
?>

