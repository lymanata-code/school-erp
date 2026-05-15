<?php

namespace App\Livewire\Admin\Branches;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Branches')]
class BranchManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $branch_code = '';

    public string $name = '';

    public string $address = '';

    public string $phone = '';

    public string $email = '';

    public ?int $manager_id = null;

    public ?string $open_time = null;

    public ?string $close_time = null;

    public string $timezone = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'branch_code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'manager_id' => 'nullable|exists:users,id',
            'open_time' => 'nullable',
            'close_time' => 'nullable',
            'timezone' => 'nullable|string|max:255',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Branch::class;
    }

    protected function getFormState(): array
    {
        return $this->only([
            'company_id', 'branch_code', 'name', 'address', 'phone', 'email',
            'manager_id', 'open_time', 'close_time', 'timezone', 'status',
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset([
            'company_id', 'branch_code', 'name', 'address', 'phone', 'email',
            'manager_id', 'open_time', 'close_time', 'timezone',
        ]);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        if ($this->editingId) {
            Branch::findOrFail($this->editingId)->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            Branch::create($data);
            flash()->success(__('admin.created_successfully'));
        }
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Branch::with(['company', 'manager'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('branch_code', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate($this->perPage);

        return view('livewire.admin.branches.branch-manager', [
            'rows' => $rows,
            'companies' => Company::query()->where('status', 'active')->orderBy('name')->get(),
            'users' => User::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }
}
