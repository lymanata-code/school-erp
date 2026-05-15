<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.permissions')</h5>
        <div class="ms-auto">
            @can('permissions.create')
                <button type="button" wire:click="openCreate" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> @t('admin.new')
                </button>
            @endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.permissions')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Module *</label>
                        <input type="text" class="form-control @error('module') is-invalid @enderror" wire:model.defer="module">
                        @error('module') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Action *</label>
                        <input type="text" class="form-control @error('action') is-invalid @enderror" wire:model.defer="action" placeholder="view / create / edit / delete">
                        @error('action') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Guard</label>
                        <input type="text" class="form-control" wire:model.defer="guard_name">
                    </div>
                    <div class="col-12">
                        <label class="form-label">@lang('admin.description')</label>
                        <textarea class="form-control" wire:model.defer="description" rows="2"></textarea>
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
                        <option>10</option><option>15</option><option>25</option><option>50</option><option>100</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Action</th>
                            <th>@lang('admin.name')</th>
                            <th>Guard</th>
                            <th class="text-end">@lang('admin.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="perm-{{ $row->id }}">
                                <td><span class="badge bg-info text-dark">{{ $row->module }}</span></td>
                                <td><code>{{ $row->action }}</code></td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->guard_name }}</td>
                                <td class="text-end">
                                    @can('permissions.edit')
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>
                                    @endcan
                                    @can('permissions.delete')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $rows->links() }}</div>
        </div>
    </div>
</div>
