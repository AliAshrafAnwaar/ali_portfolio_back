<?php

declare(strict_types=1);

namespace App\Traits;

use App\Exceptions\HobbyTypeNotFoundException;
use App\Exceptions\ProfileNotFoundException;
use Illuminate\Http\JsonResponse;
use Throwable;

trait HandlesApiExceptions
{
    /**
     * Execute a callback and wrap any known exceptions into a consistent JSON error response.
     *
     * @param  callable(): mixed  $callback
     */
    protected function handle(callable $callback): JsonResponse
    {
        try {
            $result = $callback();

            return $result instanceof JsonResponse ? $result : response()->json($result);
        } catch (ProfileNotFoundException $e) {
            return $this->errorResponse($e->getMessage() ?: 'Profile not found.', 404);
        } catch (HobbyTypeNotFoundException $e) {
            return $this->errorResponse($e->getMessage() ?: 'Hobby type not found.', 404);
        } catch (Throwable $e) {
            $isDev = app()->environment('local', 'testing');
            report($e);
            return $this->errorResponse(
                $isDev ? $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine() : 'An unexpected error occurred.',
                500
            );
        }
    }

    protected function errorResponse(string $message, int $status): JsonResponse
    {
        return response()->json([
            'error' => [
                'message' => $message,
                'status' => $status,
            ],
        ], $status);
    }
}
