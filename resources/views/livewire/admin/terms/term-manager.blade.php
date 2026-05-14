<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.terms')</h5>
        <div class="ms-auto">
            @can('terms.create')<button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>@endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.terms')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-5" wire:ignore.self>
                        <label class="form-label">@lang('admin.academic_years') *</label>
                        <select class="form-select @error('academic_year_id') is-invalid @enderror" wire:model.defer="academic_year_id" data-tom-select wire:ignore>
                            <option value="">—</option>
                            @foreach ($years as $y)<option value="{{ $y->id }}">{{ $y->name }}</option>@endforeach
                        </select>
                        @error('academic_year_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Seq</label>
                        <input type="number" min="1" class="form-control" wire:model.defer="sequence">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start *</label>
                        <input type="text" class="form-control @error('start_date') is-invalid @enderror" data-flatpickr wire:model.defer="start_date">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End *</label>
                        <input type="text" class="form-control @error('end_date') is-invalid @enderror" data-flatpickr wire:model.defer="end_date">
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
                    <input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search">
                </div>
                <div class="col-md-2">
                    <select class="form-select" wire:model.live="perPage">
                        <option>10</option><option>15</option><option>25</option><option>50</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr><th>@lang('admin.academic_years')</th><th>@lang('admin.name')</th><th>Seq</th><th>Start</th><th>End</th><th>@lang('admin.status')</th><th class="text-end">@lang('admin.actions')</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="t-{{ $row->id }}">
                                <td>{{ $row->academicYear?->name }}</td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->sequence }}</td>
                                <td>{{ optional($row->start_date)->format('Y-m-d') }}</td>
                                <td>{{ optional($row->end_date)->format('Y-m-d') }}</td>
                                <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.' . $row->status) }}</span></td>
                                <td class="text-end">
                                    @can('terms.edit')<button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>@endcan
                                    @can('terms.delete')<button class="btn btn-sm btn-outline-danger" onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>@endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $rows->links() }}</div>
        </div>
    </div>
</div>
