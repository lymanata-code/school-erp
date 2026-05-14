<?php

namespace App\Livewire\Admin\Departments;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Departments')]
class DepartmentManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public ?int $branch_id = null;

    public string $name = '';

    public string $type = 'academic';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Department::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'branch_id', 'name', 'type', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'branch_id', 'name']);
        $this->type = 'academic';
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Department::findOrFail($this->editingId)->update($data) : Department::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Department::with(['company', 'branch'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.departments.department-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }
}
