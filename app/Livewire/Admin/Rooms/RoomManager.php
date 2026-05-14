<?php

namespace App\Livewire\Admin\Rooms;

use App\Livewire\Concerns\InteractsWithCrud;
use App\Models\Branch;
use App\Models\Room;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.admin_layout')]
#[Title('Rooms')]
class RoomManager extends Component
{
    use InteractsWithCrud, WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public ?int $branch_id = null;

    public string $room_no = '';

    public string $room_type = 'classroom';

    public int $capacity = 0;

    public string $floor = '';

    public string $building = '';

    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'branch_id' => 'required|exists:branches,id',
            'room_no' => 'required|string|max:255',
            'room_type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:0',
            'floor' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:255',
            'status' => 'required|string|max:50',
        ];
    }

    protected function modelClass(): string
    {
        return Room::class;
    }

    protected function getFormState(): array
    {
        return $this->only(['branch_id', 'room_no', 'room_type', 'capacity', 'floor', 'building', 'status']);
    }

    protected function resetForm(): void
    {
        $this->reset(['branch_id', 'room_no', 'floor', 'building']);
        $this->room_type = 'classroom';
        $this->capacity = 0;
        $this->status = 'active';
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $data = $this->validate();
        $this->editingId ? Room::findOrFail($this->editingId)->update($data) : Room::create($data);
        flash()->success(__('admin.'.($this->editingId ? 'updated' : 'created').'_successfully'));
        $this->closeForm();
        $this->resetPage();
    }

    public function render()
    {
        $rows = Room::with('branch')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('room_no', 'like', "%{$this->search}%")->orWhere('building', 'like', "%{$this->search}%");
            }))
            ->orderBy($this->sortField, $this->sortDir)->paginate($this->perPage);

        return view('livewire.admin.rooms.room-manager', [
            'rows' => $rows,
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }
}
