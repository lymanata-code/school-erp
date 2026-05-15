<?php

namespace App\Livewire\Admin\Subjects;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\Department;
use App\Models\Subject;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Subjects')]
class SubjectManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public ?int $department_id = null;

    public string $code = '';

    public string $name = '';

    public string $type = 'theory';

    public float $credit_hours = 0;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'department_id' => 'nullable|exists:departments,id',
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'credit_hours' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Subject::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'department_id', 'code', 'name', 'type', 'credit_hours', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'department_id', 'code', 'name']);
        $this->type = 'theory';
        $this->credit_hours = 0;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Subject::findOrFail($this->editingId)->update($data) : Subject::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Subject::with(['company', 'department'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.subjects.subject-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }
}
