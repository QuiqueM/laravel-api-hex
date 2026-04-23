<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Src\Application\User\FindUserById\FindUserByIdHandler;
use Src\Application\User\FindUserById\FindUserByIdQuery;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Infrastructure\User\Http\Resources\UserResource;

final class FindUserByIdController extends Controller
{
    public function __construct(
        private readonly FindUserByIdHandler $handler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $response = $this->handler->handle(new FindUserByIdQuery(id: $id));

            return (new UserResource($response))->response();

        } catch (UserNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}
