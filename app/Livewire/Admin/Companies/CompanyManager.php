<?php

namespace App\Livewire\Admin\Companies;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Company;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Companies')]
class CompanyManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $code = '';

    public string $name = '';

    public string $legal_name = '';

    public string $owner_name = '';

    public string $phone = '';

    public string $email = '';

    public string $website = '';

    public string $address = '';

    public string $tax_no = '';

    public string $license_no = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'code' => 'required|string|max:255|unique:companies,code,'.($this->editingId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'tax_no' => 'nullable|string|max:255',
            'license_no' => 'nullable|string|max:255',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Company::class;
    }

    protected function getFormState(): array
    {
        return $this->only([
            'code', 'name', 'legal_name', 'owner_name', 'phone', 'email',
            'website', 'address', 'tax_no', 'license_no', 'status',
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset([
            'code', 'name', 'legal_name', 'owner_name', 'phone', 'email',
            'website', 'address', 'tax_no', 'license_no',
        ]);
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            Company::findOrFail($this->editingId)->update($data);
            flash()->success(__('admin.updated_successfully'));
        } else {
            Company::create($data);
            flash()->success(__('admin.created_successfully'));
        }

        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Company::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('code', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)
            ->paginate($this->perPage);

        return view('livewire.admin.companies.company-manager', compact('rows'));
    }
}
