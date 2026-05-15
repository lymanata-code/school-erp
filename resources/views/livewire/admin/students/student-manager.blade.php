<div>
    <div class="d-flex align-items-center mb-3"><h5 class="mb-0">@t('admin.students')</h5><div class="ms-auto">@can('students.create')<button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>@endcan</div></div>

    @if ($showForm)
        <div class="card mb-3"><div class="card-header d-flex align-items-center"><strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.students')</strong><button type="button" class="btn-close ms-auto" wire:click="closeForm"></button></div>
        <div class="card-body"><form wire:submit.prevent="save" class="row g-3">
            <div class="col-md-4" wire:ignore.self><label class="form-label">@lang('admin.companies') *</label><select class="form-select @error('company_id') is-invalid @enderror" wire:model.defer="company_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Student code *</label><input type="text" class="form-control @error('student_code') is-invalid @enderror" wire:model.defer="student_code"></div>
            <div class="col-md-4"><label class="form-label">@lang('admin.status')</label><select class="form-select" wire:model.defer="status" data-tom-select wire:ignore><option value="active">@lang('admin.active')</option><option value="inactive">@lang('admin.inactive')</option></select></div>
            <div class="col-md-4"><label class="form-label">First name *</label><input type="text" class="form-control @error('first_name') is-invalid @enderror" wire:model.defer="first_name"></div>
            <div class="col-md-4"><label class="form-label">Last name</label><input type="text" class="form-control" wire:model.defer="last_name"></div>
            <div class="col-md-2"><label class="form-label">@lang('admin.gender')</label><select class="form-select" wire:model.defer="gender" data-tom-select wire:ignore><option value="">—</option><option value="male">@lang('admin.male')</option><option value="female">@lang('admin.female')</option></select></div>
            <div class="col-md-2"><label class="form-label">@lang('admin.date_of_birth')</label><input type="text" class="form-control" data-flatpickr wire:model.defer="dob"></div>
            <div class="col-md-2"><label class="form-label">Blood group</label><input type="text" class="form-control" wire:model.defer="blood_group"></div>
            <div class="col-md-3"><label class="form-label">Nationality</label><input type="text" class="form-control" wire:model.defer="nationality"></div>
            <div class="col-md-3"><label class="form-label">Religion</label><input type="text" class="form-control" wire:model.defer="religion"></div>
            <div class="col-12"><label class="form-label">@lang('admin.address')</label><textarea class="form-control" rows="2" wire:model.defer="address"></textarea></div>
            <div class="col-12 text-end"><button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> @lang('admin.save')</button></div>
        </form></div></div>
    @endif

    <div class="card"><div class="card-body">
        <div class="row align-items-end mb-3 g-2"><div class="col-md-4"><input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search"></div><div class="col-md-2"><select class="form-select" wire:model.live="perPage"><option>10</option><option>15</option><option>25</option><option>50</option></select></div></div>
        <div class="table-responsive"><table class="table table-striped align-middle mb-0">
            <thead><tr><th>Code</th><th>@lang('admin.name')</th><th>@lang('admin.gender')</th><th>@lang('admin.date_of_birth')</th><th>@lang('admin.status')</th><th class="text-end">@lang('admin.actions')</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="stu-{{ $row->id }}">
                        <td>{{ $row->student_code }}</td><td>{{ $row->full_name }}</td><td>{{ $row->gender }}</td><td>{{ optional($row->dob)->format('Y-m-d') }}</td>
                        <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.'.$row->status) }}</span></td>
                        <td class="text-end">
                            @can('students.edit')<button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>@endcan
                            @can('students.delete')<button class="btn btn-sm btn-outline-danger" onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>@endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">@lang('admin.no_records')</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <div class="mt-3">{{ $rows->links() }}</div>
    </div></div>
</div>
