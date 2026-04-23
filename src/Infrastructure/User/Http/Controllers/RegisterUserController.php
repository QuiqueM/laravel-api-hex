<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Src\Application\User\RegisterUser\RegisterUserCommand;
use Src\Application\User\RegisterUser\RegisterUserHandler;
use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Infrastructure\User\Http\Requests\RegisterUserRequest;
use Src\Infrastructure\User\Http\Resources\UserResource;

final class RegisterUserController extends Controller
{
    public function __construct(
        private readonly RegisterUserHandler $handler,
    ) {}

    public function __invoke(RegisterUserRequest $request): JsonResponse
    {
        try {
            $response = $this->handler->handle(
                new RegisterUserCommand(
                    name: $request->validated('name'),
                    email: $request->validated('email'),
                    password: $request->validated('password'),
                )
            );

            return (new UserResource($response))
                ->response()
                ->setStatusCode(201);

        } catch (UserAlreadyExistsException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }
    }
}
