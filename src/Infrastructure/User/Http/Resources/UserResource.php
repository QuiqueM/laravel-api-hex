<?php

declare(strict_types=1);

namespace Src\Infrastructure\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserResource extends JsonResource
{
    public function __construct(private readonly object $data)
    {
        parent::__construct($data);
    }

    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->data->id,
            'name'       => $this->data->name,
            'email'      => $this->data->email,
            'created_at' => $this->data->createdAt,
        ];
    }
}
