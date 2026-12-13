<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->latest()->get();
        $wishlist = $user->wishlistProducts()->latest('wishlists.created_at')->get();
        $reviews = Review::where('user_id', $user->id)->with('product')->latest()->get();

        return view('profile.index', compact('user', 'orders', 'wishlist', 'reviews'));
    }

    /**
     * Status semua pesanan milik user (JSON) — dipolling halaman profil supaya
     * perubahan status dari admin langsung terlihat tanpa reload.
     */
    public function statuses(): JsonResponse
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        return response()
            ->json($orders->map(fn (Order $o) => [
                'order_id' => $o->order_id,
                'status'   => $o->transaction_status,
                'label'    => $o->label(),
                'next_step'=> $o->nextStepText(),
            ])->values())
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:80', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:200', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 3 karakter.',
            'username.alpha_dash'=> 'Username hanya boleh huruf, angka, minus, dan garis bawah.',
            'username.unique'    => 'Username sudah dipakai.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('ok', 'Profil berhasil diperbarui.');
    }

    public function toggleWishlist(Request $request, Product $product)
    {
        $user = Auth::user();
        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->first();
        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
            $status = 'added';
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => $status]);
        }

        return back()->with('ok', $status === 'added' ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
    }
}