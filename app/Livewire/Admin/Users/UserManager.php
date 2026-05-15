<?php

namespace App\Livewire\Admin\Users;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Users')]
class UserManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $user_type = 'staff';

    public bool $is_super_admin = false;

    public string $status = 'active';

    /** @var int[] */
    public array $role_ids = [];

    /** @var int[] */
    public array $branch_ids = [];

    protected function rules(): array
    {
        return [
            'company_id' => 'nullable|exists:companies,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.($this->editingId ?? 'NULL'),
            'phone' => 'nullable|string|max:255',
            'password' => $this->editingId ? 'nullable|min:6|confirmed' : 'required|min:6|confirmed',
            'user_type' => 'required|string|max:50',
            'is_super_admin' => 'boolean',
            'status' => 'required|string|max:50',
            'role_ids' => 'array',
            'role_ids.*' => 'exists:roles,id',
            'branch_ids' => 'array',
            'branch_ids.*' => 'exists:branches,id',
        ];
    }

    protected function modelClass(): string
    {
        return User::class;
    }

    protected function getFormState(): array
    {
        return $this->only([
            'company_id', 'name', 'email', 'phone',
            'user_type', 'is_super_admin', 'status',
        ]);
    }

    protected function fillFromModel(Model $model): void
    {
        parent::fillFromModel($model);
        /** @var User $model */
        $this->role_ids = $model->roles()->pluck('roles.id')->all();
        $this->branch_ids = $model->branches()->pluck('branches.id')->all();
        $this->password = '';
        $this->password_confirmation = '';
    }

    protected function resetForm(): void
    {
        $this->reset([
            'company_id', 'name', 'email', 'phone',
            'password', 'password_confirmation', 'is_super_admin',
            'role_ids', 'branch_ids',
        ]);
        $this->user_type = 'staff';
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $roleIds = $data['role_ids'] ?? [];
        $branchIds = $data['branch_ids'] ?? [];
        unset($data['role_ids'], $data['branch_ids'], $data['password_confirmation']);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            if (! empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            $user->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            $data['password'] = Hash::make($data['password']);
            $user = User::create($data);
            flash()->success(__('admin.created_successfully'));
        }

        $user->roles()->sync($roleIds);
        $user->branches()->sync($branchIds);

        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = User::query()
            ->with(['roles', 'company'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate($this->perPage);

        return view('livewire.admin.users.user-manager', [
            'rows' => $rows,
            'companies' => Company::query()->where('status', 'active')->orderBy('name')->get(),
            'roles' => Role::query()->orderBy('name')->get(),
            'branches' => Branch::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }
}
