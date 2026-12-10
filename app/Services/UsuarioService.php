<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UsuarioRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    public function __construct(
        private UsuarioRepositoryInterface $usuarioRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->usuarioRepository->getAll();
    }

    public function findById(int $id): ?User
    {
        return $this->usuarioRepository->findById($id);
    }

    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['active'] = $data['active'] ?? true;

        return $this->usuarioRepository->create($data);
    }

    public function update(User $user, array $data): User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->usuarioRepository->update($user, $data);
    }

    public function delete(User $user): bool
    {
        return $this->usuarioRepository->delete($user);
    }

    public function getByRole(string $role): Collection
    {
        return $this->usuarioRepository->getByRole($role);
    }

    public function getActives(): Collection
    {
        return User::where('active', true)->orderBy('name')->get();
    }
}