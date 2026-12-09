<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Customer::withCount('orders')->latest();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        $limit = min((int) $request->query('limit', 25), 100);

        return $this->successResponse($query->limit($limit)->get(), 'Data pelanggan berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $phone = $this->normalizePhone($validated['phone']);

        if (Customer::where('phone', $phone)->exists()) {
            return $this->errorResponse('Nomor WhatsApp sudah terdaftar atas nama pelanggan lain.', 422);
        }

        $customer = Customer::create([
            'name' => $validated['name'],
            'phone' => $phone,
            'notes' => $validated['notes'] ?? null,
        ]);

        return $this->successResponse($customer, 'Pelanggan baru berhasil disimpan.', 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        $customer->load(['orders' => fn($q) => $q->with('service')->latest()->limit(10)]);

        return $this->successResponse($customer, 'Detail pelanggan ditemukan.');
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'phone' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('customers', 'phone')->ignore($customer->id)],
            'notes' => 'nullable|string',
        ]);

        if (!empty($validated['phone'])) {
            $validated['phone'] = $this->normalizePhone($validated['phone']);
        }

        $customer->update($validated);

        return $this->successResponse($customer->fresh(), 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): JsonResponse
    {
        if ($customer->orders()->exists()) {
            return $this->errorResponse('Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.', 422);
        }

        $customer->delete();
        return $this->successResponse(null, 'Data pelanggan berhasil dihapus.');
    }
}
