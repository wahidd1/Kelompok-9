<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\Admin;
use App\Models\Pengguna;
use App\Models\PersonalAccessToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait ApiResponse
{
    protected function ok(mixed $data = null, string $message = 'Berhasil.', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function created(mixed $data = null, string $message = 'Data berhasil dibuat.'): JsonResponse
    {
        return $this->ok($data, $message, 201);
    }

    protected function fail(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    protected function actor(Request $request): Admin|Pengguna
    {
        return $request->attributes->get('api_actor');
    }

<<<<<<< HEAD
    protected function optionalActor(Request $request): Admin|Pengguna|null
    {
        return $request->attributes->get('api_actor');
=======
    protected function actorId(Request $request): int
    {
        return (int) $this->actor($request)->getKey();
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
    }

    protected function role(Request $request): ?string
    {
        return $request->attributes->get('api_role');
    }

    protected function accessToken(Request $request): ?PersonalAccessToken
    {
        return $request->attributes->get('api_token');
    }
}
