<?php

namespace App\Livewire\Admin\AcademicYears;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\Company;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Academic Years')]
class AcademicYearManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public ?int $branch_id = null;

    public string $name = '';

    public ?string $start_date = null;

    public ?string $end_date = null;

    public bool $is_current = false;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_current' => 'boolean',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return AcademicYear::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'branch_id', 'name', 'start_date', 'end_date', 'is_current', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'branch_id', 'name', 'start_date', 'end_date', 'is_current']);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        if ($this->editingId) {
            AcademicYear::findOrFail($this->editingId)->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            AcademicYear::create($data);
            flash()->success(__('admin.created_successfully'));
        }
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = AcademicYear::with(['company', 'branch'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate($this->perPage);

        return view('livewire.admin.academic-years.academic-year-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }
}
