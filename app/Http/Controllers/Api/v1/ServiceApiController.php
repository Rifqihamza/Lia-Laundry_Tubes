<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LaundryService;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = LaundryService::query()->orderBy('service_name');

        if (!$request->boolean('all')) {
            $query->where('is_active', true);
        }

        return $this->successResponse($query->get(), 'Daftar layanan berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:100',
            'price_per_kg' => 'required|numeric|min:500',
            'estimated_days' => 'required|integer|min:1|max:30',
            'is_active' => 'nullable|boolean',
        ]);

        $service = LaundryService::create([
            'service_name' => $validated['service_name'],
            'price_per_kg' => $validated['price_per_kg'],
            'estimated_days' => $validated['estimated_days'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return $this->successResponse($service, 'Layanan baru berhasil ditambahkan.', 201);
    }

    public function show(LaundryService $service): JsonResponse
    {
        return $this->successResponse($service, 'Detail layanan ditemukan.');
    }

    // PUT/PATCH /api/v1/services/{service}
    public function update(Request $request, LaundryService $service): JsonResponse
    {
        $validated = $request->validate([
            'service_name' => 'sometimes|required|string|max:100',
            'price_per_kg' => 'sometimes|required|numeric|min:500',
            'estimated_days' => 'sometimes|required|integer|min:1|max:30',
            'is_active' => 'sometimes|boolean',
        ]);

        $service->update($validated);

        return $this->successResponse($service->fresh(), 'Data layanan berhasil diperbarui.');
    }

    public function destroy(LaundryService $service): JsonResponse
    {
        if (Order::where('service_id', $service->id)->exists()) {
            $service->update(['is_active' => false]);
            return $this->successResponse($service, 'Layanan memiliki riwayat transaksi sehingga statusnya dinonaktifkan.');
        }

        $service->delete();
        return $this->successResponse(null, 'Layanan berhasil dihapus permanen.');
    }
}
