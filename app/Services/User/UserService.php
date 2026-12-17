<?php 

namespace App\Services\User;

use App\DTOs\User\RegisterUserDTO;
use App\DTOs\User\UserDataDTO;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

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

    public function createUser(RegisterUserDTO $dto, string $password): UserDataDTO
    {
        $user = User::create([
            'name' => $dto->name,
            'nama_lengkap' => $dto->name,
            'email' => $dto->email,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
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

        $user->revokeTokens();

        return UserDataDTO::fromModel($user);
    }

    public function deleteUser(string $id): void 
    {
        $user = User::find($id);
        if(empty($user))
            throw new \Exception('User tidak ditemukan', 404);

        DB::transaction(function () use ($user) {
            $this->releaseRestrictingReferences((string) $user->getKey());
            $user->delete();
        });
    }

    /**
     * Some databases (e.g. production imported from an older schema) still have
     * foreign keys to `users` with ON DELETE RESTRICT / NO ACTION. Those block user
     * deletion (MySQL error 1451). Nullable columns are set to NULL first;
     * if a NOT NULL column still references this user, deletion is rejected with a clear message.
     */
    private function releaseRestrictingReferences(string $userId): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $references = DB::select(
            "SELECT kcu.TABLE_NAME AS tbl, kcu.COLUMN_NAME AS col, c.IS_NULLABLE AS nullable
             FROM information_schema.REFERENTIAL_CONSTRAINTS rc
             JOIN information_schema.KEY_COLUMN_USAGE kcu
               ON kcu.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA
              AND kcu.CONSTRAINT_NAME = rc.CONSTRAINT_NAME
              AND kcu.TABLE_NAME = rc.TABLE_NAME
             JOIN information_schema.COLUMNS c
               ON c.TABLE_SCHEMA = kcu.TABLE_SCHEMA
              AND c.TABLE_NAME = kcu.TABLE_NAME
              AND c.COLUMN_NAME = kcu.COLUMN_NAME
             WHERE rc.CONSTRAINT_SCHEMA = DATABASE()
               AND rc.REFERENCED_TABLE_NAME = 'users'
               AND rc.DELETE_RULE IN ('RESTRICT', 'NO ACTION')"
        );

        $blocking = [];

        foreach ($references as $ref) {
            $query = DB::table($ref->tbl)->where($ref->col, $userId);

            if ($ref->nullable === 'YES') {
                $query->update([$ref->col => null]);
            } elseif ($query->exists()) {
                $blocking[] = $ref->tbl;
            }
        }

        if ($blocking !== []) {
            throw new \Exception(
                'User tidak dapat dihapus karena masih terhubung dengan data: ' . implode(', ', array_unique($blocking)) . '.',
                422
            );
        }
    }

    /**
     * Password sementara acak, berbeda untuk setiap user baru.
     */
    public function generateInitialPassword(): string
    {
        return Str::password(14, symbols: false);
    }
}
