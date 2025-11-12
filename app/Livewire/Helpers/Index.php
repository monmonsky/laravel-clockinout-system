<?php

namespace App\Livewire\Helpers;

use App\Models\Helper;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';

    protected $queryString = ['search', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function toggleStatus($helperId)
    {
        $helper = Helper::where('id', $helperId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $helper->update([
            'status' => $helper->status === 'active' ? 'inactive' : 'active'
        ]);

        session()->flash('message', 'Status ART berhasil diubah.');
    }

    public function deleteHelper($helperId)
    {
        $helper = Helper::where('id', $helperId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $helper->delete();

        session()->flash('message', 'ART berhasil dihapus.');
    }

    public function render()
    {
        $query = Helper::where('user_id', auth()->id());

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        $helpers = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.helpers.index', [
            'helpers' => $helpers
        ]);
    }
}
