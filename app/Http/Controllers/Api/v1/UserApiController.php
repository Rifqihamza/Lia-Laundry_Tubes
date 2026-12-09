<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()->orderBy('name');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        return $this->successResponse($query->get(), 'Data staf berhasil diambil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,cashier,employee',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => !empty($validated['phone']) ? $this->normalizePhone($validated['phone']) : null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return $this->successResponse($user, 'Akun staf baru berhasil dibuat.', 201);
    }

    public function show(User $user): JsonResponse
    {
        return $this->successResponse($user, 'Detail staf ditemukan.');
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'email' => ['sometimes', 'required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'sometimes|required|in:admin,cashier,employee',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if (!empty($validated['phone'])) {
            $validated['phone'] = $this->normalizePhone($validated['phone']);
        }

        $user->update($validated);

        return $this->successResponse($user->fresh(), 'Data staf berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($request->user()?->id === $user->id) {
            return $this->errorResponse('Anda tidak dapat menonaktifkan akun yang sedang dipakai login.', 422);
        }

        $hasOrders = Order::where('confirmed_by', $user->id)
            ->orWhere('processed_by', $user->id)
            ->exists();

        if ($hasOrders) {
            $user->update(['is_active' => false]);
            return $this->successResponse($user, 'Staf memiliki riwayat transaksi sehingga akunnya dinonaktifkan.');
        }

        $user->delete();
        return $this->successResponse(null, 'Akun staf berhasil dihapus.');
    }
}
