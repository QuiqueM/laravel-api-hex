<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Src\Application\User\UpdateUser\UpdateUserCommand;
use Src\Application\User\UpdateUser\UpdateUserHandler;
use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Infrastructure\User\Http\Requests\UpdateUserRequest;
use Src\Infrastructure\User\Http\Resources\UserResource;

final class UpdateUserController extends Controller
{
    public function __construct(
        private readonly UpdateUserHandler $handler,
    ) {}

    public function __invoke(UpdateUserRequest $request, string $id): JsonResponse
    {
        try {
            $response = $this->handler->handle(
                new UpdateUserCommand(
                    id: $id,
                    name: $request->validated('name'),
                    email: $request->validated('email'),
                )
            );

            return (new UserResource($response))->response();

        } catch (UserNotFoundException $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        } catch (UserAlreadyExistsException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }
}
