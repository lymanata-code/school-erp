<?php

namespace App\Livewire\Admin\SchoolShifts;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\SchoolShift;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('School Shifts')]
class SchoolShiftManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $branch_id = null;

    public string $name = '';

    public ?string $start_time = null;

    public ?string $end_time = null;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return SchoolShift::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['branch_id', 'name', 'start_time', 'end_time', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['branch_id', 'name', 'start_time', 'end_time']);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? SchoolShift::findOrFail($this->editingId)->update($data) : SchoolShift::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = SchoolShift::with('branch')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.school-shifts.school-shift-manager', [
            'rows' => $rows,
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }
}
