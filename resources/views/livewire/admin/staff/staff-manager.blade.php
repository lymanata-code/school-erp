<div>
    <div class="d-flex align-items-center mb-3"><h5 class="mb-0">@t('admin.staff')</h5><div class="ms-auto">@can('staff.create')<button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>@endcan</div></div>

    @if ($showForm)
        <div class="card mb-3"><div class="card-header d-flex align-items-center"><strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.staff')</strong><button type="button" class="btn-close ms-auto" wire:click="closeForm"></button></div>
        <div class="card-body"><form wire:submit.prevent="save" class="row g-3">
            <div class="col-md-3" wire:ignore.self><label class="form-label">@lang('admin.companies') *</label><select class="form-select @error('company_id') is-invalid @enderror" wire:model.defer="company_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-3" wire:ignore.self><label class="form-label">@lang('admin.branches')</label><select class="form-select" wire:model.defer="branch_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
            <div class="col-md-3" wire:ignore.self><label class="form-label">@lang('admin.departments')</label><select class="form-select" wire:model.defer="department_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
            <div class="col-md-3" wire:ignore.self><label class="form-label">@lang('admin.designations')</label><select class="form-select" wire:model.defer="designation_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($designations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Staff Code *</label><input type="text" class="form-control @error('staff_code') is-invalid @enderror" wire:model.defer="staff_code"></div>
            <div class="col-md-5"><label class="form-label">@lang('admin.name') *</label><input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name"></div>
            <div class="col-md-2"><label class="form-label">@lang('admin.gender')</label><select class="form-select" wire:model.defer="gender" data-tom-select wire:ignore><option value="">—</option><option value="male">@lang('admin.male')</option><option value="female">@lang('admin.female')</option></select></div>
            <div class="col-md-2"><label class="form-label">@lang('admin.date_of_birth')</label><input type="text" class="form-control" data-flatpickr wire:model.defer="dob"></div>
            <div class="col-md-3"><label class="form-label">@lang('admin.phone')</label><input type="text" class="form-control" wire:model.defer="phone"></div>
            <div class="col-md-3"><label class="form-label">@lang('admin.email')</label><input type="email" class="form-control" wire:model.defer="email"></div>
            <div class="col-md-3"><label class="form-label">Joining</label><input type="text" class="form-control" data-flatpickr wire:model.defer="joining_date"></div>
            <div class="col-md-3"><label class="form-label">Basic salary</label><input type="number" step="0.01" min="0" class="form-control" wire:model.defer="basic_salary"></div>
            <div class="col-md-6"><label class="form-label">@lang('admin.address')</label><textarea class="form-control" rows="2" wire:model.defer="address"></textarea></div>
            <div class="col-md-3" wire:ignore.self><label class="form-label">User account</label><select class="form-select" wire:model.defer="user_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Type</label><select class="form-select" wire:model.defer="employment_type" data-tom-select wire:ignore><option value="full_time">Full time</option><option value="part_time">Part time</option><option value="contract">Contract</option></select></div>
            <div class="col-md-3"><label class="form-label">@lang('admin.status')</label><select class="form-select" wire:model.defer="status" data-tom-select wire:ignore><option value="active">@lang('admin.active')</option><option value="inactive">@lang('admin.inactive')</option></select></div>
            <div class="col-12 text-end"><button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> @lang('admin.save')</button></div>
        </form></div></div>
    @endif

    <div class="card"><div class="card-body">
        <div class="row align-items-end mb-3 g-2"><div class="col-md-4"><input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search"></div><div class="col-md-2"><select class="form-select" wire:model.live="perPage"><option>10</option><option>15</option><option>25</option><option>50</option></select></div></div>
        <div class="table-responsive"><table class="table table-striped align-middle mb-0">
            <thead><tr><th>Code</th><th>@lang('admin.name')</th><th>@lang('admin.branches')</th><th>@lang('admin.departments')</th><th>@lang('admin.designations')</th><th>@lang('admin.phone')</th><th>@lang('admin.status')</th><th class="text-end">@lang('admin.actions')</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="st-{{ $row->id }}">
                        <td>{{ $row->staff_code }}</td><td>{{ $row->name }}</td><td>{{ $row->branch?->name ?? '—' }}</td><td>{{ $row->department?->name ?? '—' }}</td><td>{{ $row->designation?->name ?? '—' }}</td><td>{{ $row->phone }}</td>
                        <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.'.$row->status) }}</span></td>
                        <td class="text-end">
                            @can('staff.edit')<button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>@endcan
                            @can('staff.delete')<button class="btn btn-sm btn-outline-danger" onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>@endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="mt-3">{{ $rows->links() }}</div>
    </div></div>
</div>
