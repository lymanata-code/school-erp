<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.academic_years')</h5>
        <div class="ms-auto">
            @can('academic_years.create')
                <button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>
            @endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.academic_years')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-5" wire:ignore.self>
                        <label class="form-label">@lang('admin.companies') *</label>
                        <select class="form-select @error('company_id') is-invalid @enderror" wire:model.defer="company_id" data-tom-select wire:ignore>
                            <option value="">—</option>
                            @foreach ($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                        @error('company_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4" wire:ignore.self>
                        <label class="form-label">@lang('admin.branches')</label>
                        <select class="form-select" wire:model.defer="branch_id" data-tom-select wire:ignore>
                            <option value="">— All —</option>
                            @foreach ($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">@lang('admin.status')</label>
                        <select class="form-select" wire:model.defer="status" data-tom-select wire:ignore>
                            <option value="active">@lang('admin.active')</option>
                            <option value="inactive">@lang('admin.inactive')</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name" placeholder="e.g. 2026 – 2027">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start *</label>
                        <input type="text" class="form-control @error('start_date') is-invalid @enderror" data-flatpickr wire:model.defer="start_date">
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End *</label>
                        <input type="text" class="form-control @error('end_date') is-invalid @enderror" data-flatpickr wire:model.defer="end_date">
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="isCurrentYear" wire:model.defer="is_current">
                            <label class="form-check-label" for="isCurrentYear">Current</label>
                        </div>
                    </div>

                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> @lang('admin.save')</button>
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
                        <option>10</option><option>15</option><option>25</option><option>50</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>@lang('admin.name')</th>
                            <th>@lang('admin.companies')</th>
                            <th>@lang('admin.branches')</th>
                            <th>Start</th><th>End</th>
                            <th>Current</th>
                            <th>@lang('admin.status')</th>
                            <th class="text-end">@lang('admin.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="ay-{{ $row->id }}">
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->company?->name }}</td>
                                <td>{{ $row->branch?->name ?? '—' }}</td>
                                <td>{{ optional($row->start_date)->format('Y-m-d') }}</td>
                                <td>{{ optional($row->end_date)->format('Y-m-d') }}</td>
                                <td>@if ($row->is_current) <span class="badge bg-warning text-dark">Current</span> @endif</td>
                                <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.' . $row->status) }}</span></td>
                                <td class="text-end">
                                    @can('academic_years.edit')
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>
                                    @endcan
                                    @can('academic_years.delete')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $rows->links() }}</div>
        </div>
    </div>
</div>
