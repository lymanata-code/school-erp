<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.companies')</h5>
        <div class="ms-auto">
            @can('companies.create')
                <button type="button" wire:click="openCreate" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> @t('admin.new')
                </button>
            @endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.companies')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.code') *</label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" wire:model.defer="code">
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Legal Name</label>
                        <input type="text" class="form-control" wire:model.defer="legal_name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Owner</label>
                        <input type="text" class="form-control" wire:model.defer="owner_name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.phone')</label>
                        <input type="text" class="form-control" wire:model.defer="phone">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.email')</label>
                        <input type="email" class="form-control" wire:model.defer="email">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Website</label>
                        <input type="text" class="form-control" wire:model.defer="website">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tax No</label>
                        <input type="text" class="form-control" wire:model.defer="tax_no">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">License No</label>
                        <input type="text" class="form-control" wire:model.defer="license_no">
                    </div>
                    <div class="col-12">
                        <label class="form-label">@lang('admin.address')</label>
                        <textarea class="form-control" wire:model.defer="address" rows="2"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.status')</label>
                        <select class="form-select" wire:model.defer="status" data-tom-select wire:ignore>
                            <option value="active">@lang('admin.active')</option>
                            <option value="inactive">@lang('admin.inactive')</option>
                        </select>
                    </div>

                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> @lang('admin.save')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row align-items-end mb-3 g-2">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">@lang('admin.search')</label>
                    <input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">@lang('admin.per_page')</label>
                    <select class="form-select" wire:model.live="perPage">
                        <option>10</option><option>15</option><option>25</option><option>50</option><option>100</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th wire:click="sortBy('code')" role="button">@lang('admin.code')</th>
                            <th wire:click="sortBy('name')" role="button">@lang('admin.name')</th>
                            <th>@lang('admin.phone')</th>
                            <th>@lang('admin.email')</th>
                            <th>@lang('admin.status')</th>
                            <th class="text-end">@lang('admin.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="company-{{ $row->id }}">
                                <td>{{ $row->code }}</td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->phone }}</td>
                                <td>{{ $row->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ __('admin.' . $row->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @can('companies.edit')
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endcan
                                    @can('companies.delete')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $rows->links() }}
            </div>
        </div>
    </div>
</div>
