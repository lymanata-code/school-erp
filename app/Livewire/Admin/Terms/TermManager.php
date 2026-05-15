<?php

namespace App\Livewire\Admin\Terms;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\AcademicYear;
use App\Models\Term;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Terms')]
class TermManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $academic_year_id = null;

    public string $name = '';

    public ?string $start_date = null;

    public ?string $end_date = null;

    public int $sequence = 1;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'sequence' => 'required|integer|min:1',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Term::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['academic_year_id', 'name', 'start_date', 'end_date', 'sequence', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['academic_year_id', 'name', 'start_date', 'end_date']);
        $this->sequence = 1;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        if ($this->editingId) {
            Term::findOrFail($this->editingId)->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            Term::create($data);
            flash()->success(__('admin.created_successfully'));
        }
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Term::with('academicYear')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('academic_year_id')->orderBy('sequence')
            ->paginate($this->perPage);

        return view('livewire.admin.terms.term-manager', [
            'rows' => $rows,
            'years' => AcademicYear::orderBy('start_date', 'desc')->get(),
        ]);
    }
}
