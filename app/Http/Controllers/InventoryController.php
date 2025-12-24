<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'     => 'required|integer',
            'product_name'   => 'required|string|max:255',
            'serial_number'  => 'nullable|string|max:255',
            'expiry_date'    => 'nullable|date',
        ]);

        Inventory::create($validated);

        return redirect()->back();
    }
}
