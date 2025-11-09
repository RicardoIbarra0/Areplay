<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(10);
        return view('customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = Customer::with('sales.product')->findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    public function create()
    {
        return view('customers.create'); // Crea una vista llamada 'customers/create.blade.php'
    }

    public function edit(Customer $customer)
    {
        $customers = Customer::orderBy('name')->get(); // Ordenamos por nombre
        return view('customers.edit', compact('customer', 'customers'));
    }
    public function update(Request $request, Customer $customer)
{
    $request->validate([
        'name' => 'required',
        'email' => 'nullable|email',
        'ci' => 'nullable',
        'phone' => 'nullable',
        'address' => 'nullable',
    ]);

    $customer->update($request->all());

    return redirect()->route('products.index')->with('success', 'Cliente actualizado correctamente.');
}
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:customers,email',
                'ci' => 'nullable|string|max:20',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
            ]);

            Customer::create($request->all());

            return redirect()->route('products.index')->with('success', 'Cliente creado con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'Error al crear el cliente.');
        }
    }
}