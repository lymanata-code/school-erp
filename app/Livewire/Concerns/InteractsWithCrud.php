<?php

namespace App\Livewire\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Shared CRUD machinery for Livewire admin index/form components.
 *
 * Conventions: each consumer defines a $rules array (Livewire 3 style or the
 * legacy property) plus modelClass() / messageKeyPrefix() so we can issue
 * consistent flasher messages and SweetAlert2 confirms.
 */
trait InteractsWithCrud
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $search = '';

    public int $perPage = 15;

    public string $sortField = 'id';

    public string $sortDir = 'desc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDir = 'asc';
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showForm = true;
    }

    public function openEdit(int $id): void
    {
        $this->resetForm();
        $this->editingId = $id;
        $model = $this->modelClass()::findOrFail($id);
        $this->fillFromModel($model);
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    public function delete(int $id): void
    {
        $model = $this->modelClass()::findOrFail($id);
        $model->delete();
        flash()->success(__('admin.deleted_successfully'));
    }

    /** Default implementation — components can override. */
    protected function fillFromModel(Model $model): void
    {
        foreach (array_keys($this->getFormState()) as $key) {
            if (array_key_exists($key, $model->getAttributes())) {
                $this->{$key} = $model->{$key};
            }
        }
    }

    /** Components must implement these. */
    abstract protected function modelClass(): string;

    abstract protected function getFormState(): array;

    abstract protected function resetForm(): void;
}
