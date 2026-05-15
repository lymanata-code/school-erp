<?php

namespace App\Livewire\Admin\Staff;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Staff;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Staff')]
class StaffManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public ?int $branch_id = null;

    public ?int $user_id = null;

    public ?int $department_id = null;

    public ?int $designation_id = null;

    public string $staff_code = '';

    public string $name = '';

    public string $gender = '';

    public ?string $dob = null;

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public ?string $joining_date = null;

    public float $basic_salary = 0;

    public string $employment_type = 'full_time';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'user_id' => 'nullable|exists:users,id',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'staff_code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'joining_date' => 'nullable|date',
            'basic_salary' => 'nullable|numeric|min:0',
            'employment_type' => 'nullable|string|max:50',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Staff::class;
    }

    protected function getFormState(): array
    {
        return $this->only([
            'company_id', 'branch_id', 'user_id', 'department_id', 'designation_id',
            'staff_code', 'name', 'gender', 'dob', 'phone', 'email', 'address',
            'joining_date', 'basic_salary', 'employment_type', 'status',
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset([
            'company_id', 'branch_id', 'user_id', 'department_id', 'designation_id',
            'staff_code', 'name', 'gender', 'dob', 'phone', 'email', 'address', 'joining_date',
        ]);
        $this->basic_salary = 0;
        $this->employment_type = 'full_time';
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Staff::findOrFail($this->editingId)->update($data) : Staff::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Staff::with(['company', 'branch', 'department', 'designation'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")->orWhere('staff_code', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.staff.staff-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
            'branches' => Branch::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }
}
