<?php

namespace App\Livewire\Admin\Roles;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Roles')]
class RoleManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $name = '';

    public string $guard_name = 'web';

    public string $description = '';

    public string $status = 'active';

    /** @var int[] */
    public array $permission_ids = [];

    protected function rules(): array
    {
        return [
            'company_id' => 'nullable|exists:companies,id',
            'name' => 'required|string|max:255',
            'guard_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50',
            'permission_ids' => 'array',
            'permission_ids.*' => 'exists:permissions,id',
        ];
    }

    protected function modelClass(): string
    {
        return Role::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'name', 'guard_name', 'description', 'status']);
    }

    protected function fillFromModel(Model $model): void
    {
        parent::fillFromModel($model);
        /** @var Role $model */
        $this->permission_ids = $model->permissions()->pluck('permissions.id')->all();
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'name', 'description', 'permission_ids']);
        $this->guard_name = 'web';
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $permissionIds = $data['permission_ids'] ?? [];
        unset($data['permission_ids']);

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $role->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            $role = Role::create($data);
            flash()->success(__('admin.created_successfully'));
        }
        $role->permissions()->sync($permissionIds);

        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Role::query()
            ->with('permissions')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate($this->perPage);

        $allPermissions = Permission::orderBy('module')->orderBy('action')->get()->groupBy('module');

        return view('livewire.admin.roles.role-manager', [
            'rows' => $rows,
            'companies' => Company::query()->where('status', 'active')->orderBy('name')->get(),
            'allPermissions' => $allPermissions,
        ]);
    }
}
