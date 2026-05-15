<?php

namespace App\Livewire\Admin\Students;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\Student;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Students')]
class StudentManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $student_code = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $gender = '';

    public ?string $dob = null;

    public string $blood_group = '';

    public string $nationality = '';

    public string $religion = '';

    public string $address = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'student_code' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'nationality' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Student::class;
    }

    protected function getFormState(): array
    {
        return $this->only([
            'company_id', 'student_code', 'first_name', 'last_name', 'gender', 'dob',
            'blood_group', 'nationality', 'religion', 'address', 'status',
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'student_code', 'first_name', 'last_name', 'gender', 'dob', 'blood_group', 'nationality', 'religion', 'address']);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Student::findOrFail($this->editingId)->update($data) : Student::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Student::with('company')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('student_code', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.students.student-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
        ]);
    }
}
