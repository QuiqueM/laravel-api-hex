# Laravel API — Arquitectura Hexagonal

API REST construida con Laravel 13 y PHP 8.4, implementando **Arquitectura Hexagonal (Ports & Adapters)** para el módulo de gestión de usuarios. El dominio de negocio es completamente independiente del framework.

## Requisitos

- PHP 8.4
- Composer 2.x
- SQLite (incluido con PHP) o MySQL/PostgreSQL

## Instalación

```bash
git clone <repositorio>
cd laravel-api-hex

composer install

cp .env.example .env
php artisan key:generate
php artisan migrate

php artisan serve
```

## Endpoints

Base URL: `http://localhost:8000/api`

### Registrar usuario

```http
POST /auth/register
Content-Type: application/json

{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "secret123",
    "password_confirmation": "secret123"
}
```

| Código | Descripción |
|--------|-------------|
| `201`  | Usuario creado correctamente |
| `409`  | El email ya está registrado |
| `422`  | Error de validación |

### Buscar usuario por ID

```http
GET /users/{id}
```

| Código | Descripción |
|--------|-------------|
| `200`  | Usuario encontrado |
| `404`  | Usuario no existe |

### Editar usuario

```http
PATCH /users/{id}
Content-Type: application/json

{
    "name": "Nuevo Nombre",
    "email": "nuevo@example.com"
}
```

Ambos campos son opcionales. Se puede enviar solo `name`, solo `email`, o ambos.

| Código | Descripción |
|--------|-------------|
| `200`  | Usuario actualizado |
| `404`  | Usuario no existe |
| `409`  | El email pertenece a otro usuario |
| `422`  | Error de validación |

### Eliminar usuario

```http
DELETE /users/{id}
```

| Código | Descripción |
|--------|-------------|
| `204`  | Usuario eliminado |
| `404`  | Usuario no existe |

### Formato de respuesta

Todos los endpoints exitosos devuelven la misma estructura:

```json
{
    "data": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "name": "Juan Pérez",
        "email": "juan@example.com",
        "created_at": "2026-04-22T10:00:00+00:00"
    }
}
```

> El campo `password` nunca aparece en ninguna respuesta.

## Arquitectura

El proyecto implementa **Arquitectura Hexagonal** dividiendo el código en tres capas bajo el directorio `src/`:

```
src/
├── Domain/                         # Núcleo — sin dependencias externas
│   └── User/
│       ├── Entities/
│       │   └── User.php            # Entidad raíz del agregado
│       ├── ValueObjects/
│       │   ├── UserId.php          # UUID validado
│       │   ├── Email.php           # Email normalizado
│       │   └── Password.php        # Hash bcrypt encapsulado
│       ├── Repositories/
│       │   └── UserRepositoryInterface.php   # Puerto de salida
│       └── Exceptions/
│           ├── UserAlreadyExistsException.php
│           └── UserNotFoundException.php
│
├── Application/                    # Casos de uso — orquesta el dominio
│   └── User/
│       ├── RegisterUser/
│       │   ├── RegisterUserCommand.php
│       │   ├── RegisterUserHandler.php
│       │   └── RegisterUserResponse.php
│       ├── FindUserById/
│       │   ├── FindUserByIdQuery.php
│       │   ├── FindUserByIdHandler.php
│       │   └── FindUserByIdResponse.php
│       ├── UpdateUser/
│       │   ├── UpdateUserCommand.php
│       │   ├── UpdateUserHandler.php
│       │   └── UpdateUserResponse.php
│       └── DeleteUser/
│           ├── DeleteUserCommand.php
│           └── DeleteUserHandler.php
│
└── Infrastructure/                 # Adaptadores — implementaciones concretas
    ├── User/
    │   ├── Persistence/
    │   │   └── EloquentUserRepository.php   # Adaptador de BD
    │   └── Http/
    │       ├── Controllers/
    │       │   ├── RegisterUserController.php
    │       │   ├── FindUserByIdController.php
    │       │   ├── UpdateUserController.php
    │       │   └── DeleteUserController.php
    │       ├── Requests/
    │       │   ├── RegisterUserRequest.php
    │       │   └── UpdateUserRequest.php
    │       └── Resources/
    │           └── UserResource.php
    └── Providers/
        └── UserServiceProvider.php          # Inyección de dependencias
```

### Principios aplicados

**Dominio aislado** — La capa `Domain` no importa nada de Laravel ni de ninguna librería de infraestructura. Puede probarse con PHPUnit puro.

**Puertos y Adaptadores** — `UserRepositoryInterface` es el puerto. `EloquentUserRepository` es el adaptador. Si mañana se cambia de MySQL a MongoDB, solo cambia el adaptador.

**Command / Query** — Las operaciones de escritura usan `Command` y las de lectura usan `Query`, siguiendo la convención CQRS a nivel de nomenclatura.

**Value Objects** — `Email`, `Password` y `UserId` encapsulan sus propias reglas de validación. Es imposible crear un email inválido o un password débil desde fuera de sus constructores.

**Sin password en lectura** — `findById` selecciona explícitamente las columnas `id`, `name`, `email`, `created_at`. El hash de password nunca se carga en operaciones de solo consulta.

## Tests

La suite cubre los tres niveles de la arquitectura:

```bash
# Ejecutar todos los tests
php artisan test

# Solo unit tests
php artisan test --testsuite=Unit

# Solo feature tests
php artisan test --testsuite=Feature
```

```
Tests:    54 passed (110 assertions)
Duration: ~8s
```

### Estructura de tests

```
tests/
├── Unit/
│   ├── Domain/User/
│   │   ├── ValueObjects/
│   │   │   ├── EmailTest.php       # 7 casos
│   │   │   ├── PasswordTest.php    # 5 casos
│   │   │   └── UserIdTest.php      # 5 casos
│   │   └── Entities/
│   │       └── UserTest.php        # 4 casos
│   └── Application/User/
│       ├── RegisterUserHandlerTest.php   # 4 casos
│       ├── FindUserByIdHandlerTest.php   # 2 casos
│       ├── UpdateUserHandlerTest.php     # 5 casos
│       └── DeleteUserHandlerTest.php     # 2 casos
└── Feature/User/
    ├── RegisterUserFeatureTest.php       # 6 casos
    ├── FindUserByIdFeatureTest.php       # 3 casos
    ├── UpdateUserFeatureTest.php         # 7 casos
    └── DeleteUserFeatureTest.php         # 4 casos
```

Los **unit tests** no tocan base de datos. Los handlers se prueban con el repositorio mockeado, verificando la lógica de negocio de forma aislada y en milisegundos.

Los **feature tests** usan SQLite en memoria (`DB_DATABASE=:memory:`) y prueban el flujo completo desde el request HTTP hasta la persistencia.

## Stack

| Componente | Versión |
|---|---|
| PHP | 8.4 |
| Laravel | 13.x |
| PHPUnit | 12.x |
| ramsey/uuid | 4.x |
| Base de datos | SQLite / MySQL / PostgreSQL |
