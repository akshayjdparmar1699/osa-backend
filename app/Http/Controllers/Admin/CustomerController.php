<?php

namespace App\Http\Controllers\Admin;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Filter array for old selected values
        $filter = $request->only('search', 'status');

        $customers = Customer::query()
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'LIKE', $request->search . '%');
            })
            ->when(isset($request->status) && $request->status !== '', function ($q) use ($request) {
                $q->where('is_active', $request->status);
            })
            ->orderBy('id', 'desc')
            ->simplePaginate(session('pagination_value') ?? config('constants.pagination_value'));

        return view('admin.customers.index', compact('customers', 'filter'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('customer-add');

        return view('admin.customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('customer-add');

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'phone' => 'required|digits:10',
            'village' => 'required|string',
            'note' => 'nullable|string'
        ]);

        try {
            Customer::create($validated);

            return redirect()->route('customers.index')
                ->with('success', 'Customer created successfully');
        } catch (\Exception $e) {
            return back()->with('failure', 'Error creating Customer: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $this->authorize('customer-edit');

        $customer = Customer::findOrFail($id);

        return view('admin.customers.edit', [
            'customer' => $customer
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorize('customer-edit');

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'phone' => 'required|digits:10',
            'village' => 'required|string',
            'note' => 'nullable|string'
        ]);

        try {
            $customer = Customer::findOrFail($id);
            $customer->update($validated);

            return redirect()->route('customers.index')
                ->with('success', 'Customer updated successfully');
        } catch (\Exception $e) {
            return back()->with('failure', 'Error updating Customer: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->authorize('customer-delete');

        try {
            Customer::findOrFail($id)->delete();

            return redirect()->route('customers.index')
                ->with('success', 'Customer deleted successfully');
        } catch (\Exception $e) {
            return back()->with('failure', 'Error deleting Customer: ' . $e->getMessage());
        }
    }

    /**
     * Change status (active / inactive)
     */
    public function changeStatus($id)
    {
        $this->authorize('customer-status');

        $customer = Customer::findOrFail($id);
        $customer->is_active = !$customer->is_active;
        $customer->save();

        return back()->with('success', 'Customer status updated successfully.');
    }

    /**
     * Change pagination record count
     */
    public function setRecords($records)
    {
        session()->put('pagination_value', $records);
        return back();
    }
}
