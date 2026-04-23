<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Src\Application\User\DeleteUser\DeleteUserCommand;
use Src\Application\User\DeleteUser\DeleteUserHandler;
use Src\Domain\User\Exceptions\UserNotFoundException;

final class DeleteUserController extends Controller
{
    public function __construct(
        private readonly DeleteUserHandler $handler,
    ) {}

    public function __invoke(string $id): JsonResponse
    {
        try {
            $this->handler->handle(new DeleteUserCommand(id: $id));

            return response()->json(null, 204);

        } catch (UserNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }
}
