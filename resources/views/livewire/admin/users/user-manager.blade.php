<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.users')</h5>
        <div class="ms-auto">
            @can('users.create')
                <button type="button" wire:click="openCreate" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> @t('admin.new')
                </button>
            @endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center">
                <strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.users')</strong>
                <button type="button" class="btn-close ms-auto" wire:click="closeForm"></button>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">@lang('admin.name') *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">@lang('admin.email') *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model.defer="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.phone')</label>
                        <input type="text" class="form-control" wire:model.defer="phone">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">User Type</label>
                        <select class="form-select" wire:model.defer="user_type" data-tom-select wire:ignore>
                            <option value="staff">Staff</option>
                            <option value="teacher">Teacher</option>
                            <option value="parent">Parent</option>
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">@lang('admin.status')</label>
                        <select class="form-select" wire:model.defer="status" data-tom-select wire:ignore>
                            <option value="active">@lang('admin.active')</option>
                            <option value="inactive">@lang('admin.inactive')</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password {{ $editingId ? '(leave blank to keep)' : '*' }}</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm password</label>
                        <input type="password" class="form-control" wire:model.defer="password_confirmation">
                    </div>

                    <div class="col-md-6" wire:ignore.self>
                        <label class="form-label">@lang('admin.companies')</label>
                        <select class="form-select" wire:model.defer="company_id" data-tom-select wire:ignore>
                            <option value="">—</option>
                            @foreach ($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="isSuperAdmin" wire:model.defer="is_super_admin">
                            <label class="form-check-label" for="isSuperAdmin">Super Admin</label>
                        </div>
                    </div>

                    <div class="col-md-6" wire:ignore.self>
                        <label class="form-label">@lang('admin.roles')</label>
                        <select class="form-select" wire:model.defer="role_ids" multiple data-tom-select wire:ignore>
                            @foreach ($roles as $r)
                                <option value="{{ $r->id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6" wire:ignore.self>
                        <label class="form-label">@lang('admin.branches')</label>
                        <select class="form-select" wire:model.defer="branch_ids" multiple data-tom-select wire:ignore>
                            @foreach ($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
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
                            <th>@lang('admin.email')</th>
                            <th>@lang('admin.roles')</th>
                            <th>Type</th>
                            <th>@lang('admin.status')</th>
                            <th class="text-end">@lang('admin.actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr wire:key="user-{{ $row->id }}">
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->email }}</td>
                                <td>
                                    @foreach ($row->roles as $role)
                                        <span class="badge bg-info text-dark me-1">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $row->user_type }}</td>
                                <td>
                                    <span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ __('admin.' . $row->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @can('users.edit')
                                        <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>
                                    @endcan
                                    @can('users.delete')
                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $rows->links() }}</div>
        </div>
    </div>
</div>
