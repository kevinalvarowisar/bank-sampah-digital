<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['q'] ?? '');

        $customers = User::query()
            ->where('role', 'nasabah')
            ->orderBy('name')
            ->orderBy('id');

        if ($search !== '') {
            $pattern = "%{$search}%";

            $customers->where(function ($query) use ($pattern) {
                $query->where('name', 'like', $pattern)
                    ->orWhere('phone', 'like', $pattern)
                    ->orWhere('customer_code', 'like', $pattern);
            });
        }

        return view('customer-accounts.index', [
            'customers' => $customers->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('customer-accounts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/\A[0-9]{8,20}\z/', 'unique:users,phone'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Kata sandi terlalu panjang. Gunakan kata sandi yang lebih pendek.');
                    }
                },
            ],
        ], [
            'phone.regex' => 'Nomor telepon harus berisi 8 sampai 20 angka tanpa spasi atau tanda hubung.',
        ], [
            'name' => 'nama nasabah',
            'email' => 'alamat email',
            'phone' => 'nomor telepon',
            'password' => 'kata sandi',
        ]);

        $customer = new User();
        $customer->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'customer_code' => 'SK-' . Str::ulid(),
            'password' => Hash::make($validated['password']),
            'role' => 'nasabah',
            'points_balance' => 0,
        ])->save();

        return redirect()
            ->route('customer-accounts.index')
            ->with('status', "Akun nasabah berhasil dibuat. Kode nasabah: {$customer->customer_code}.");
    }
}