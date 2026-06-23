<?php

namespace App\Livewire;

use App\Models\Tracking;
use Livewire\Component;
use Livewire\WithPagination;

class HistoricoComponent extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    protected $queryString = ['search', 'statusFilter'];

    public function render()
    {
        $query = Tracking::query();

        if ($this->search) {
            $query->where('tracking_code', 'like', "%{$this->search}%");
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $trackings = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('livewire.historico-component', [
            'trackings' => $trackings,
        ]);
    }
}
