<?php

namespace App\Livewire\Admin\Guardians;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use App\Models\Guardian;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Guardians')]
class GuardianManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $company_id = null;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $occupation = '';

    public string $address = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Guardian::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['company_id', 'name', 'phone', 'email', 'occupation', 'address', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['company_id', 'name', 'phone', 'email', 'occupation', 'address']);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Guardian::findOrFail($this->editingId)->update($data) : Guardian::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Guardian::with('company')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")->orWhere('phone', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.guardians.guardian-manager', [
            'rows' => $rows,
            'companies' => Company::orderBy('name')->get(),
        ]);
    }
}
