<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) ($request->query('q') ?? $request->query('search') ?? ''));
        $columns = Schema::getColumnListing('customers');

        $items = Customer::query()
            ->when($q !== '', function ($query) use ($q, $columns) {
                $query->where(function ($sub) use ($q, $columns) {
                    $searchable = array_intersect(
                        ['full_name', 'name', 'email', 'whatsapp_number', 'phone', 'city', 'shipping_address', 'address'],
                        $columns
                    );

                    foreach ($searchable as $index => $col) {
                        if ($index === 0) {
                            $sub->where($col, 'like', "%{$q}%");
                        } else {
                            $sub->orWhere($col, 'like', "%{$q}%");
                        }
                    }
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'        => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255'],
            'whatsapp_number'  => ['required', 'string', 'max:40'],
            'city'             => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string'],
        ]);

        $payload = $this->buildPayload($validated);
        Customer::create($payload);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'full_name'        => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'max:255'],
            'whatsapp_number'  => ['required', 'string', 'max:40'],
            'city'             => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string'],
        ]);

        $payload = $this->buildPayload($validated);
        $customer->update($payload);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    private function buildPayload(array $validated): array
    {
        $data = [
            'name'             => $validated['full_name'],
            'full_name'        => $validated['full_name'],
            'email'            => $validated['email'],
            'phone'            => $validated['whatsapp_number'],
            'whatsapp_number'  => $validated['whatsapp_number'],
            'city'             => $validated['city'],
            'address'          => $validated['shipping_address'],
            'shipping_address' => $validated['shipping_address'],
        ];

        $columns = Schema::getColumnListing('customers');

        return array_intersect_key($data, array_flip($columns));
    }
}