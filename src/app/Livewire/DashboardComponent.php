<?php

namespace App\Livewire;

use App\Models\Tracking;
use Livewire\Component;

class DashboardComponent extends Component
{
    public function render()
    {
        $total = Tracking::count();
        $delivered = Tracking::where('delivered', true)->count();
        $inTransit = Tracking::where('status', 'IN_TRANSIT')->count();
        $returned = Tracking::where('status', 'RETURNED')->count();
        $cancelled = Tracking::where('status', 'CANCELLED')->count();
        $failed = Tracking::where('status', 'DELIVERY_FAILED')->count();
        $recent = Tracking::latest()->take(5)->get();

        return view('livewire.dashboard-component', compact(
            'total', 'delivered', 'inTransit', 'returned', 'cancelled', 'failed', 'recent'
        ));
    }
}
