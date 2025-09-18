<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // Lihat semua order customer
    public function index()
    {
        $orders = auth()->user()->orders;
        return view('orders.index', compact('orders'));
    }

    // Checkout
    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('orders.checkout', compact('cart'));
    }

    // Simpan order
    public function placeOrder(Request $request)
    {
        // Simpan order ke database
        $order = auth()->user()->orders()->create([
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'total' => $request->total,
        ]);

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat');
    }

    // Batalkan order (sebelum shipping)
    public function cancel($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status == 'pending') {
            $order->update(['status' => 'canceled']);
            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan');
        }

        return redirect()->back()->with('error', 'Pesanan sudah diproses, tidak bisa dibatalkan');
    }
}
