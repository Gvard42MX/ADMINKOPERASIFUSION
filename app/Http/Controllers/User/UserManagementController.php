<?php

namespace App\Http\Controllers\User;

use Illuminate\Validation\Rule;
use App\DTOs\User\RegisterUserDTO;
use App\DTOs\User\UserDataDTO;
use App\Enums\User\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Requests\User\RegisterUserRequest;
use App\Models\LoginHistory;
use App\Models\User;
use App\Services\Koperasi\AuditService;
use App\Services\User\UserService;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function __construct(private UserService $service) {}

    public function index(Request $request)
    {
        $users = $this->service->getUsers($request->keyword, $request->page);
        $isSuperAdmin = auth()->check()
            && in_array(auth()->user()->role, [
                UserRole::IT_SUPPORT->value,
                UserRole::SYSTEM_MANAGEMENT->value,
            ], true);

        return view('user-management.index', [
            'users' => $users,
            'roleOptions' => $this->getRoleOptions(),
            'userManagementI18n' => $this->getUserManagementI18n(),
            'isSuperAdmin' => $isSuperAdmin,
            'isSystemManagement' => auth()->user()?->role === UserRole::SYSTEM_MANAGEMENT->value,
            'superAdminRole' => UserRole::IT_SUPPORT->value,
        ]);
    }

    public function loginHistory(Request $request)
    {
        $this->ensureLoginHistoryAccess();

        $keyword = trim((string) $request->keyword);
        $loginHistoryQuery = LoginHistory::query()
            ->with('user:id,name,email,role')
            ->latest('logged_in_at');

        if ($keyword !== '') {
            $loginHistoryQuery->where(function ($query) use ($keyword) {
                $query->where('ip_address', 'like', '%' . $keyword . '%')
                    ->orWhere('user_agent', 'like', '%' . $keyword . '%')
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('name', 'like', '%' . $keyword . '%')
                            ->orWhere('email', 'like', '%' . $keyword . '%')
                            ->orWhere('role', 'like', '%' . $keyword . '%');
                    });
            });
        }

        $loginHistories = $loginHistoryQuery
            ->paginate(10)
            ->withQueryString();

        return view('user-management.login-history', [
            'loginHistories' => $loginHistories,
        ]);
    }

    public function show(string $userId)
    {
        try
        {
            $user = $this->service->getUser($userId);
            return response()->json([
                'message' => 'User berhasil ditemukan',
                'data' => $user
            ]);
        }
        catch(\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ? $e->getCode() : 500);
        }
    }

    public function store(RegisterUserRequest $request)
    {
        $dto = RegisterUserDTO::fromArray($request->validated());
        $this->ensureCanAssignPrivilegedRole($dto->role);

        $password = $this->service->generateInitialPassword();
        $this->service->createUser($dto, $password);

        session()->flash(
            'success',
            'User berhasil ditambahkan. Password sementara (hanya ditampilkan sekali): ' . $password
        );
        return response()->json(['success' => true]);
    }

    public function sendResetPasswordLink(string $id)
    {
        try 
        {
            $this->service->sendResetPasswordLink($id);

            session()->flash('success', 'Link reset password berhasil dikirim');
            return response()->json(['success' => true]);
        }
        catch(\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ? $e->getCode() : 500);
        }
    }

    public function update(EditUserRequest $request)
    {
        try 
        {
            $userDTO = UserDataDTO::fromArray($request->validated());
            $this->ensureCanModifyTargetUser($userDTO->id, $userDTO->role);
            $this->service->updateUser($userDTO->id, $userDTO);


            session()->flash('success', 'User berhasil diupdate');
            return response()->json(['success' => true]);
        }
        catch(\Exception $e)
        {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ? $e->getCode() : 500);
        }
    }

    public function updatePassword(Request $request, string $id)
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, [
                UserRole::IT_SUPPORT->value,
                UserRole::SYSTEM_MANAGEMENT->value,
            ], true),
            403
        );

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', Rule::notIn(\App\Support\DefaultPassword::all())],
        ], [
            'password.required' => __('app.user_management.password_required'),
            'password.min' => __('app.user_management.password_min', ['min' => 8]),
            'password.not_in' => 'Password bawaan tidak boleh dipakai.',
        ]);

        try
        {
            $targetUser = User::find($id);
            if(empty($targetUser))
                throw new \Exception(__('app.user_management.user_not_found'), 404);

            if(
                auth()->user()->role !== UserRole::SYSTEM_MANAGEMENT->value
                && $targetUser->role === UserRole::IT_SUPPORT->value
            ) {
                throw new \Exception(__('app.user_management.super_admin_password_locked'), 403);
            }

            if ($targetUser->role === UserRole::SYSTEM_MANAGEMENT->value) {
                $this->service->sendResetPasswordLinkForUser($targetUser);

                session()->flash('success', 'Link reset password Sistem Management berhasil dikirim ke email.');
                return response()->json([
                    'success' => true,
                    'message' => 'Link reset password Sistem Management berhasil dikirim ke email.',
                ]);
            }

            $this->service->updatePassword($id, $validated['password']);
            AuditService::catat('ubah_password_user', $targetUser, null, null, 'Mengubah password user #' . $targetUser->id . '.');

            session()->flash('success', __('app.user_management.password_updated'));
            return response()->json([
                'success' => true,
                'message' => __('app.user_management.password_updated'),
            ]);
        }
        catch(\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e)
        {
            return response()->json([
                'message' => $e->getMessage() ?: 'Akses ditolak.',
            ], $e->getStatusCode());
        }
        catch(\Exception $e)
        {
            report($e);
            $status = in_array((int) $e->getCode(), [403, 404, 422], true) ? (int) $e->getCode() : 500;
            return response()->json([
                'message' => $status === 500 ? 'Gagal memperbarui password user.' : $e->getMessage(),
            ], $status);
        }
    }
    
    public function delete(string $id)
    {
        try 
        {
            $targetUser = User::find($id);
            if (!$targetUser) {
                return response()->json(['message' => __('app.user_management.user_not_found')], 404);
            }

            if ((string) $targetUser->id === (string) auth()->id()) {
                return response()->json(['message' => 'Tidak dapat menghapus akun yang sedang digunakan.'], 403);
            }

            $targetRole = UserRole::tryFrom((string) $targetUser->role) ?? UserRole::USER;
            $this->ensureCanModifyTargetUser($id, $targetRole);

            if ($targetUser->role === UserRole::SYSTEM_MANAGEMENT->value) {
                $smCount = User::where('role', UserRole::SYSTEM_MANAGEMENT->value)->count();
                if ($smCount <= 1) {
                    return response()->json(['message' => 'Tidak dapat menghapus satu-satunya akun Sistem Management.'], 403);
                }
            }

            $before = ['id' => $targetUser->id, 'email' => $targetUser->email, 'role' => $targetUser->role];
            $this->service->deleteUser($id);

            try {
                AuditService::catat('hapus_user', null, $before, null, 'Menghapus user #' . $id . '.');
            } catch (\Throwable $auditError) {
                report($auditError);
            }

            session()->flash('success', 'User berhasil dihapus');
            return response()->json(['success' => true]);
        }
        catch(\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e)
        {
            return response()->json([
                'message' => $e->getMessage() ?: 'Akses ditolak.',
            ], $e->getStatusCode());
        }
        catch(\Illuminate\Database\QueryException $e)
        {
            report($e);
            $isForeignKey = (int) ($e->errorInfo[1] ?? 0) === 1451;
            return response()->json([
                'message' => $isForeignKey
                    ? 'User tidak dapat dihapus karena masih terhubung dengan data lain.'
                    : 'Gagal menghapus user.',
            ], $isForeignKey ? 422 : 500);
        }
        catch(\Exception $e)
        {
            report($e);
            $status = in_array((int) $e->getCode(), [403, 404, 422], true) ? (int) $e->getCode() : 500;
            return response()->json([
                'message' => $status === 500 ? 'Gagal menghapus user.' : $e->getMessage(),
            ], $status);
        }
    }

    private function ensureLoginHistoryAccess(): void
    {
        abort_unless(
            auth()->check()
            && in_array(auth()->user()->role, [
                UserRole::IT_SUPPORT->value,
                UserRole::ADMIN->value,
                UserRole::SYSTEM_MANAGEMENT->value,
            ], true),
            403
        );
    }

    private function ensureCanAssignPrivilegedRole(UserRole $targetRole): void
    {
        $isPrivileged = in_array($targetRole, [UserRole::IT_SUPPORT, UserRole::SYSTEM_MANAGEMENT], true);
        if ($isPrivileged && auth()->user()?->role !== UserRole::SYSTEM_MANAGEMENT->value) {
            abort(403, 'Hanya Sistem Management yang dapat menetapkan role Superadmin / Sistem Management.');
        }
    }

    private function ensureCanModifyTargetUser(string $targetUserId, UserRole $newRole): void
    {
        $this->ensureCanAssignPrivilegedRole($newRole);

        $targetUser = User::find($targetUserId);
        if ($targetUser && in_array($targetUser->role, [UserRole::IT_SUPPORT->value, UserRole::SYSTEM_MANAGEMENT->value], true)) {
            if (auth()->user()?->role !== UserRole::SYSTEM_MANAGEMENT->value) {
                throw new \Exception('Hanya Sistem Management yang dapat mengubah akun Superadmin / Sistem Management.', 403);
            }
        }
    }

    private function getRoleOptions(): array
    {
        return collect(UserRole::cases())
            ->map(function (UserRole $role): array {
                $label = match ($role) {
                    UserRole::USER => __('app.user_management.roles.user'),
                    UserRole::ADMIN => __('app.user_management.roles.admin'),
                    UserRole::IT_SUPPORT => __('app.user_management.roles.it_support'),
                    UserRole::ASSET_MANAGER => __('app.user_management.roles.asset_manager'),
                    UserRole::FINANCE => __('app.user_management.roles.finance'),
                    UserRole::PEMBINA => __('app.user_management.roles.pembina'),
                    UserRole::BLASTING => __('app.user_management.roles.blasting'),
                    UserRole::QC => __('app.user_management.roles.qc'),
                    UserRole::SYSTEM_MANAGEMENT => 'Sistem Management',
                    UserRole::ADMIN_KOPERASI => 'Admin Koperasi',
                    UserRole::ADMIN_PELUNASAN => 'Admin Pelunasan',
                    UserRole::PENGAWAS_KOPERASI => 'Pengawas Koperasi',
                    UserRole::ANGGOTA_KOPERASI => 'Anggota Koperasi',
                };

                return [
                    'value' => $role->value,
                    'label' => $label,
                ];
            })
            ->values()
            ->all();
    }

    private function getUserManagementI18n(): array
    {
        return [
            'name' => __('app.user_management.name'),
            'namePlaceholder' => __('app.user_management.name_placeholder'),
            'email' => __('app.user_management.email'),
            'emailPlaceholder' => __('app.user_management.email_placeholder'),
            'role' => __('app.user_management.role'),
            'selectRole' => __('app.user_management.select_role'),
            'save' => __('app.user_management.save'),
            'password' => __('app.user_management.password'),
            'newPassword' => __('app.user_management.new_password'),
            'newPasswordPlaceholder' => __('app.user_management.new_password_placeholder'),
            'generatePassword' => __('app.user_management.generate_password'),
            'showPassword' => __('app.user_management.show_password'),
            'hidePassword' => __('app.user_management.hide_password'),
            'copyPassword' => __('app.user_management.copy_password'),
            'passwordNotice' => __('app.user_management.password_notice'),
            'passwordUpdated' => __('app.user_management.password_updated'),
            'passwordUpdateConfirm' => __('app.user_management.password_update_confirm'),
            'passwordGeneratedNote' => __('app.user_management.password_generated_note'),
            'currentPasswordUnavailable' => __('app.user_management.current_password_unavailable'),
            'passwordCopied' => __('app.user_management.password_copied'),
            'managePassword' => __('app.user_management.manage_password'),
        ];
    }
}
