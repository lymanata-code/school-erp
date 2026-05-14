<?php

namespace App\Livewire\Admin\Sections;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\ClassModel;
use App\Models\SchoolShift;
use App\Models\Section;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Sections')]
class SectionManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $branch_id = null;

    public ?int $class_id = null;

    public ?int $shift_id = null;

    public string $name = '';

    public int $capacity = 0;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'class_id' => 'required|exists:classes,id',
            'shift_id' => 'nullable|exists:school_shifts,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Section::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['branch_id', 'class_id', 'shift_id', 'name', 'capacity', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['branch_id', 'class_id', 'shift_id', 'name']);
        $this->capacity = 0;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Section::findOrFail($this->editingId)->update($data) : Section::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Section::with(['branch', 'class', 'shift'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.sections.section-manager', [
            'rows' => $rows,
            'branches' => Branch::orderBy('name')->get(),
            'classes' => ClassModel::orderBy('sequence')->get(),
            'shifts' => SchoolShift::orderBy('name')->get(),
        ]);
    }
}
