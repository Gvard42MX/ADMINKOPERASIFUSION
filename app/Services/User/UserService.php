<?php 

namespace App\Services\User;

use App\DTOs\User\RegisterUserDTO;
use App\DTOs\User\ResetPasswordDTO;
use App\DTOs\User\UserDataDTO;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class UserService 
{
    public function getUsers(?string $keyword = null, ?int $page = 1)
    {
        $keyword = trim((string) $keyword);
        $query = User::query()->orderBy('name');

        if($keyword !== '') {
            $query->where(function ($userQuery) use ($keyword) {
                $userQuery->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%')
                    ->orWhere('role', 'like', '%' . $keyword . '%');
            });
        }

        return $query
            ->paginate(10, ['*'], 'page', $page)
            ->withQueryString();
    }

    public function getUser(string $id): UserDataDTO
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);

        return UserDataDTO::fromModel($user);
    }

    public function createUser(RegisterUserDTO $dto): UserDataDTO
    {
        $user = User::create([
            'name' => $dto->name,
            'nama_lengkap' => $dto->name,
            'email' => $dto->email,
            'email_verified_at' => now(),
            'password' => Hash::make($this->getInitialUserPassword()),
            'role' => $dto->role->value
        ]);

        return UserDataDTO::fromModel($user);
    }

    public function sendResetPasswordLink(string $id): void 
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);

        $this->sendResetPasswordLinkForUser($user);
    }

    public function sendResetPasswordLinkForUser(User $user): void
    {
        $status = Password::sendResetLink([
            'email' => $user->email
        ]);

        if($status !== Password::RESET_LINK_SENT)
            throw new \Exception(__($status), 500);
    }

    public function resetPassword(ResetPasswordDTO $dto)
    {
        $password = $dto->password;
        $status = Password::reset([
            'token' => $dto->token,
            'email' => $dto->email,
            'password' => $password,
            'password_confirmation' => $password
        ], function ($user) use ($password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->save();

            $user->tokens()?->delete();
        });

        if($status !== Password::PASSWORD_RESET)
        {
            $message = match($status) 
            {
                Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kedaluwarsa',
                Password::INVALID_USER => 'Email tidak ditemukan',
                default => 'Gagal mereset password',
            };
            
            throw new \Exception($message, 400);
        }
    }

    public function updateUser(string $id, UserDataDTO $dto): UserDataDTO 
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);

        $user->update([
            'name' => $dto->name,
            'nama_lengkap' => $dto->name,
            'email' => $dto->email,
            'role' => $dto->role->value
        ]);
        
        return UserDataDTO::fromModel($user);
    }

    public function updatePassword(string $id, string $password): UserDataDTO
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);

        $user->forceFill([
            'password' => Hash::make($password),
        ])->save();

        $user->tokens()?->delete();

        return UserDataDTO::fromModel($user);
    }

    public function deleteUser(string $id): void 
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);
        
        $user->delete();
    }

    public function getInitialUserPassword(): string
    {
        return (string) config('auth.initial_user_password', 'Password-123!');
    }
}
