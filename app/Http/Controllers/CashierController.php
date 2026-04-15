<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    // tampilkan produk + cart
    public function index()
    {
        $products = Product::all();
        $orders = Order::with('customer','employee')->latest()->get();
        return view('petugas.kasir.index', compact('products', 'orders'));
    }

    // halaman create (opsional kalau mau pisah halaman)
    public function create()
    {
        $products = Product::all();
        return view('petugas.kasir.create', compact('products'));
    }

    // simpan cart dari input qty
    public function store(Request $request)
    {
        $cart = [];

        foreach ($request->qty ?? [] as $id => $qty) {

            if ($qty > 0) {

                $product = Product::find($id);

                if (!$product) continue;

                // validasi stok
                if ($qty > $product->stock) {
                    return back()->with('error', 'Qty melebihi stok!');
                }

                $cart[$id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'qty' => $qty,
                    'subtotal' => $qty * $product->price
                ];
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('kasir.customer');
    }

    public function customer()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('kasir.index')->with('error', 'Keranjang kosong!');
        }

        return view('petugas.kasir.customer', compact('cart'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'phone' => 'required_if:status,member'
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Cart kosong!');
        }

        // =========================
        // HITUNG TOTAL AWAL
        // =========================
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }

        $customerId = null;
        $usedPoints = 0;
        $discount = 0;
        $customer = null;

        // =========================
        // MEMBER LOGIC
        // =========================
        if ($request->status == 'member') {

            $customer = Customer::where('phone', $request->phone)->first();

            // MEMBER BARU
            if (!$customer) {
                $customer = Customer::create([
                    'name' => $request->name ?? 'Member Baru',
                    'phone' => $request->phone,
                    'points' => 0
                ]);
            }

            $customerId = $customer->id;

            // =========================
            // PAKAI POIN (1 poin = 1 rupiah)
            // =========================
            if ($customer->points > 0) {
                $usedPoints = min($customer->points, $total);
                $discount = $usedPoints;

                $total -= $discount;

                $customer->points -= $usedPoints;
                $customer->save();
            }
        }

        // =========================
        // SIMPAN ORDER
        // =========================
        $order = Order::create([
            'employee_id' => auth()->id(),
            'customer_id' => $customerId,
            'sale_date' => now(),
            'total_price' => $total,
            'total_pay' => $request->pay ?? $total,
            'total_return' => ($request->pay ?? $total) - $total,
            'points_used' => $usedPoints,
        ]);

        // =========================
        // DETAIL + KURANG STOK
        // =========================
        foreach ($cart as $productId => $item) {

            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'amount' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);

            $product = Product::find($productId);
            if ($product) {
                $product->decrement('stock', $item['qty']);
            }
        }

        // =========================
        // TAMBAH POIN BARU (1%)
        // =========================
        if ($customer) {
            $earnPoints = intval($total * 0.01);
            $customer->increment('points', $earnPoints);
        }

        // =========================
        // CLEAR CART
        // =========================
        session()->forget('cart');

        return redirect()
            ->route('kasir.receipt', $order->id)
            ->with('success', 'Transaksi berhasil!');
    }

    public function receipt($id)
    {
        $order = Order::with('details.product', 'customer')->findOrFail($id);

        return view('petugas.kasir.receipt', compact('order'));
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session(['cart' => $cart]);

        return back();
    }

}