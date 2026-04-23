<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Persistence;

use App\Models\User as UserModel;
use Src\Domain\User\Entities\User;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function save(User $user): void
    {
        UserModel::updateOrCreate(
            ['id' => $user->id()->value()],
            [
                'name'       => $user->name(),
                'email'      => $user->email()->value(),
                'password'   => $user->password()->value(),
                'created_at' => $user->createdAt(),
            ]
        );
    }

    public function findById(UserId $id): ?User
    {
        $model = UserModel::select(['id', 'name', 'email', 'created_at'])
            ->find($id->value());

        return $model ? $this->toDomain($model) : null;
    }

    public function existsByEmail(Email $email, ?UserId $excludeId = null): bool
    {
        $query = UserModel::where('email', $email->value());

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId->value());
        }

        return $query->exists();
    }

    public function existsById(UserId $id): bool
    {
        return UserModel::where('id', $id->value())->exists();
    }

    public function delete(UserId $id): void
    {
        UserModel::destroy($id->value());
    }

    private function toDomain(UserModel $model): User
    {
        return new User(
            id: new UserId($model->id),
            name: $model->name,
            email: new Email($model->email),
            password: Password::fromHash(''),
            createdAt: \DateTimeImmutable::createFromInterface($model->created_at),
        );
    }
}
