<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.roles')</h5>
        <div class="ms-auto">
            @can('roles.create')
                <button type="button" wire:click="openCreate" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> @t('admin.new')
                </button>
            @endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.roles')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3" wire:ignore.self>
                        <label class="form-label">@lang('admin.companies')</label>
                        <select class="form-select" wire:model.defer="company_id" data-tom-select wire:ignore>
                            <option value="">—</option>
                            @foreach ($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">@lang('admin.status')</label>
                        <select class="form-select" wire:model.defer="status" data-tom-select wire:ignore>
                            <option value="active">@lang('admin.active')</option>
                            <option value="inactive">@lang('admin.inactive')</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">@lang('admin.description')</label>
                        <textarea class="form-control" wire:model.defer="description" rows="2"></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">@lang('admin.permissions')</label>
                        <div class="border rounded p-3" style="max-height: 360px; overflow-y: auto;">
                            @foreach ($allPermissions as $module => $perms)
                                <div class="mb-3">
                                    <strong class="text-uppercase small text-muted">{{ $module }}</strong>
                                    <div class="row mt-1">
                                        @foreach ($perms as $perm)
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="perm-{{ $perm->id }}"
                                                           value="{{ $perm->id }}"
                                                           wire:model.defer="permission_ids">
                                                    <label class="form-check-label" for="perm-{{ $perm->id }}">
                                                        {{ $perm->action }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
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
                        <option>10</option><option>15</option><option>25</option><option>50</option><option>100</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>@lang('admin.name')</th>
                            <th>@lang('admin.description')</th>
                            <th>@lang('admin.permissions')</th>
                            <th>@lang('admin.status')</th>
                            <th class="text-end">@lang('admin.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="role-{{ $row->id }}">
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->description }}</td>
                                <td><span class="badge bg-secondary">{{ $row->permissions->count() }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ __('admin.' . $row->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @can('roles.edit')
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>
                                    @endcan
                                    @can('roles.delete')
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
