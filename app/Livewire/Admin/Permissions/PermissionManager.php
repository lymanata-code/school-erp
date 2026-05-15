<?php

namespace App\Livewire\Admin\Permissions;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Permission;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Permissions')]
class PermissionManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $module = '';

    public string $name = '';

    public string $action = '';

    public string $guard_name = 'web';

    public string $description = '';

    protected function rules(): array
    {
        return [
            'module' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'action' => 'required|string|max:100',
            'guard_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    protected function modelClass(): string
    {
        return Permission::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['module', 'name', 'action', 'guard_name', 'description']);
    }

    protected function resetForm(): void
    {
        $this->reset(['module', 'name', 'action', 'description']);
        $this->guard_name = 'web';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        if ($this->editingId) {
            Permission::findOrFail($this->editingId)->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            Permission::create($data);
            flash()->success(__('admin.created_successfully'));
        }
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Permission::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('module', 'like', "%{$this->search}%")
                    ->orWhere('action', 'like', "%{$this->search}%")
                    ->orWhere('name', 'like', "%{$this->search}%");
            }))
            ->orderBy('module')->orderBy('action')
            ->paginate($this->perPage);

        return view('livewire.admin.permissions.permission-manager', compact('rows'));
    }
}
