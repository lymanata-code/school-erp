<?php

namespace App\Livewire\Admin\Designations;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\Designation;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Designations')]
class DesignationManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $name = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Designation::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'name', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'name']);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Designation::findOrFail($this->editingId)->update($data) : Designation::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Designation::with('company')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.designations.designation-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
        ]);
    }
}
