<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // =========================
    // LIST ALL CUSTOMERS
    // =========================
    public function index()
    {
        $customers = User::where('role', '!=', 'admin')->get();
        return view('admin.customers.index', compact('customers'));
    }

    // =========================
    // SHOW CUSTOMER DETAILS
    // =========================
    public function show($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customers.show', compact('customer'));
    }

    // =========================
    // EDIT CUSTOMER
    // =========================
    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    // =========================
    // UPDATE CUSTOMER INFO
    // =========================
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        $customer->update($request->only('name', 'email'));

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    // =========================
    // DELETE CUSTOMER
    // =========================
    public function destroy($id)
    {
        $customer = User::findOrFail($id);

        if ($customer->role === 'admin') {
            return back()->with('error', 'You cannot delete an admin user.');
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted.');
    }

    // =========================
    // ACTIVATE CUSTOMER ACCOUNT
    // =========================
    public function activate($id)
    {
        $customer = User::findOrFail($id);
        $customer->is_active = true;
        $customer->save();

        return back()->with('success', 'Customer account activated.');
    }

    // =========================
    // DEACTIVATE CUSTOMER ACCOUNT
    // =========================
    public function deactivate($id)
    {
        $customer = User::findOrFail($id);
        $customer->is_active = false;
        $customer->save();

        return back()->with('success', 'Customer account deactivated.');
    }
}
