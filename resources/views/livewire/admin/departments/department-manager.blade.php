<div>
    <div class="d-flex align-items-center mb-3">
        <h5 class="mb-0">@t('admin.departments')</h5>
        <div class="ms-auto">
            @can('departments.create')<button type="button" wire:click="openCreate" class="btn btn-primary"><i class="bi bi-plus-lg"></i> @t('admin.new')</button>@endcan
        </div>
    </div>

    @if ($showForm)
        <div class="card mb-3"><div class="card-header d-flex align-items-center"><strong>{{ $editingId ? __('admin.edit') : __('admin.new') }} — @lang('admin.departments')</strong><button type="button" class="btn-close ms-auto" wire:click="closeForm"></button></div>
        <div class="card-body"><form wire:submit.prevent="save" class="row g-3">
            <div class="col-md-4" wire:ignore.self><label class="form-label">@lang('admin.companies') *</label><select class="form-select @error('company_id') is-invalid @enderror" wire:model.defer="company_id" data-tom-select wire:ignore><option value="">—</option>@foreach ($companies as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>@error('company_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
            <div class="col-md-4" wire:ignore.self><label class="form-label">@lang('admin.branches')</label><select class="form-select" wire:model.defer="branch_id" data-tom-select wire:ignore><option value="">— All —</option>@foreach ($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">@lang('admin.name') *</label><input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label">Type</label><select class="form-select" wire:model.defer="type" data-tom-select wire:ignore><option value="academic">Academic</option><option value="administrative">Administrative</option><option value="support">Support</option></select></div>
            <div class="col-md-4"><label class="form-label">@lang('admin.status')</label><select class="form-select" wire:model.defer="status" data-tom-select wire:ignore><option value="active">@lang('admin.active')</option><option value="inactive">@lang('admin.inactive')</option></select></div>
            <div class="col-12 text-end"><button type="button" class="btn btn-light" wire:click="closeForm">@lang('admin.cancel')</button><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> @lang('admin.save')</button></div>
        </form></div></div>
    @endif

    <div class="card"><div class="card-body">
        <div class="row align-items-end mb-3 g-2"><div class="col-md-4"><input type="text" class="form-control" placeholder="@lang('admin.search_placeholder')" wire:model.live.debounce.300ms="search"></div><div class="col-md-2"><select class="form-select" wire:model.live="perPage"><option>10</option><option>15</option><option>25</option><option>50</option></select></div></div>
        <div class="table-responsive"><table class="table table-striped align-middle mb-0">
            <thead><tr><th>@lang('admin.name')</th><th>@lang('admin.companies')</th><th>@lang('admin.branches')</th><th>Type</th><th>@lang('admin.status')</th><th class="text-end">@lang('admin.actions')</th></tr></thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr wire:key="dept-{{ $row->id }}">
                        <td>{{ $row->name }}</td><td>{{ $row->company?->name }}</td><td>{{ $row->branch?->name ?? '—' }}</td><td>{{ $row->type }}</td>
                        <td><span class="badge bg-{{ $row->status === 'active' ? 'success' : 'secondary' }}">{{ __('admin.'.$row->status) }}</span></td>
                        <td class="text-end">
                            @can('departments.edit')<button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $row->id }})"><i class="bi bi-pencil"></i></button>@endcan
                            @can('departments.delete')<button class="btn btn-sm btn-outline-danger" onclick="SchoolERP.confirmDelete(() => @this.delete({{ $row->id }}))"><i class="bi bi-trash"></i></button>@endcan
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
