<div>
    <div class="d-flex align-items-center mb-3"><h5 class="mb-0">@t('admin.rooms')</h5><div class="ms-auto">@can('rooms.create')<button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>@endcan</div></div>

    @if ($showForm)
        <div class="card mb-3"><div class="card-header d-flex align-items-center"><strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.rooms')</strong><button type="button" class="btn-close ms-auto" wire:click="closeForm"></button></div>
        <div class="card-body"><form wire:submit.prevent="save" class="row g-3">
            <div class="col-md-4" wire:ignore.self><label class="form-label">@lang('admin.branches') *</label><select class="form-select @error('branch_id') is-invalid @enderror" wire:model.defer="branch_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select>@error('branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">Room No *</label><input type="text" class="form-control @error('room_no') is-invalid @enderror" wire:model.defer="room_no">@error('room_no')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">Type</label><select class="form-select" wire:model.defer="room_type" data-tom-select wire:ignore><option value="classroom">Classroom</option><option value="lab">Lab</option><option value="library">Library</option><option value="office">Office</option><option value="auditorium">Auditorium</option></select></div>
            <div class="col-md-3"><label class="form-label">Capacity</label><input type="number" min="0" class="form-control" wire:model.defer="capacity"></div>
            <div class="col-md-3"><label class="form-label">Floor</label><input type="text" class="form-control" wire:model.defer="floor"></div>
            <div class="col-md-3"><label class="form-label">Building</label><input type="text" class="form-control" wire:model.defer="building"></div>
            <div class="col-md-3"><label class="form-label">@lang('admin.status')</label><select class="form-select" wire:model.defer="status" data-tom-select wire:ignore><option value="active">@lang('admin.active')</option><option value="inactive">@lang('admin.inactive')</option></select></div>
            <div class="col-12 text-end"><button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> @lang('admin.save')</button></div>
        </form></div></div>
    @endif

    <div class="card"><div class="card-body">
        <div class="row align-items-end mb-3 g-2"><div class="col-md-4"><input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search"></div><div class="col-md-2"><select class="form-select" wire:model.live="perPage"><option>10</option><option>15</option><option>25</option><option>50</option></select></div></div>
        <div class="table-responsive"><table class="table table-striped align-middle mb-0">
            <thead><tr><th>Room No</th><th>@lang('admin.branches')</th><th>Type</th><th>Capacity</th><th>Floor</th><th>Building</th><th>@lang('admin.status')</th><th class="text-end">@lang('admin.actions')</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="r-{{ $row->id }}">
                        <td>{{ $row->room_no }}</td><td>{{ $row->branch?->name }}</td><td>{{ $row->room_type }}</td><td>{{ $row->capacity }}</td><td>{{ $row->floor }}</td><td>{{ $row->building }}</td>
                        <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.'.$row->status) }}</span></td>
                        <td class="text-end">
                            @can('rooms.edit')<button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>@endcan
                            @can('rooms.delete')<button class="btn btn-sm btn-outline-danger" onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>@endcan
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
