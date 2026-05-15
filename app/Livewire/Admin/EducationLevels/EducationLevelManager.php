<?php

namespace App\Livewire\Admin\EducationLevels;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\EducationLevel;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Education Levels')]
class EducationLevelManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $name = '';

    public int $sequence = 1;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'sequence' => 'required|integer|min:1',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return EducationLevel::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'name', 'sequence', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'name']);
        $this->sequence = 1;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? EducationLevel::findOrFail($this->editingId)->update($data) : EducationLevel::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = EducationLevel::with('company')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->orderBy('sequence')->paginate($this->perPage);

        return view('livewire.admin.education-levels.education-level-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
        ]);
    }
}
