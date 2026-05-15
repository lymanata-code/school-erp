<?php

namespace App\Livewire\Admin\Classes;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\ClassModel;
use App\Models\Company;
use App\Models\EducationLevel;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Classes')]
class ClassManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public ?int $level_id = null;

    public string $name = '';

    public string $code = '';

    public int $sequence = 1;

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'level_id' => 'nullable|exists:education_levels,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'sequence' => 'required|integer|min:1',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return ClassModel::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'level_id', 'name', 'code', 'sequence', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'level_id', 'name', 'code']);
        $this->sequence = 1;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? ClassModel::findOrFail($this->editingId)->update($data) : ClassModel::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = ClassModel::with(['company', 'level'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")->orWhere('code', 'like', "%{$this->search}%");
            }))
            ->orderBy('sequence')->paginate($this->perPage);

        return view('livewire.admin.classes.class-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
            'levels' => EducationLevel::orderBy('sequence')->get(),
        ]);
    }
}
