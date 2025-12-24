<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function inventory()
    {
        $items = Inventory::all();
        return view('compo.inventory', compact('items'));
    }

    public function suppliers()
    {
        return view('compo/supply');
    }

    public function employee()
    {  
        $employees = Employee::all();
        return view('compo/orders', compact('employees'));
    }

    public function reports()
    {
        $items = Inventory::select(
            'product_name',
            DB::raw('COUNT(*) as total_items'),
            
        )
        ->groupBy('product_name')
        ->get();

        $workers = Employee::all();

        return view('compo/reports', compact('items','workers'));
    }

    public function settings()
    {
        return view('compo/settings');
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'full_name'=>'required|string|max:255',
            'position'=>'required|string|max:255',
            'email'=>'required|email|unique:employees',
            'number'=>'required|string|max:11',
        ]);

        

        Employee::create($data);

        return redirect()->route('employee');
    }

    public function editEmployee(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $data=$request->validate([
            'full_name'=>'required|string|max:255',
            'position'=>'required|string|max:255',
            'email'=>'required|email|unique:employees,email,'.$employee->id,
            'number'=>'required|string|max:20',
        ]);

        $employee->update($data);
        return redirect()->route('employee');
    }

    public function deleteEmployee($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employee');
    }
}
