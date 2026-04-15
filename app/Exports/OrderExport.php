<?php

namespace App\Exports;

namespace App\Exports;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class OrderExport implements FromView
{
    public function __construct($id)
    {
        $this->id = $id;
    }

    public function view(): View
    {
        $order = Order::with('details.product', 'customer')
            ->findOrFail($this->id);

        return view('exports.order', compact('order'));
    }
}
