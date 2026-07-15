<?php

namespace App\Http\Controllers;

use App\Models\Kopi;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class KopiController {
    public function index() {
        $menus = Kopi::latest()->get();
        return view('kopi.index', compact('menus'));
    }

    public function placeOrder(Request $request) {
        $request->validate([
            'nama_pelanggan' => 'required',
            'meja' => 'required',
            'metode_pembayaran' => 'required'
        ]);

        $order = Order::create([
            'nama_pelanggan'    => $request->nama_pelanggan,
            'meja'              => $request->meja,
            'detail_pesanan'    => $request->detail_pesanan,
            'total_harga'       => $request->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status'            => 'Belum Bayar'
        ]);

        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'BREW-' . $order->id . '-' . time(),
                'gross_amount' => $order->total_harga,
            ],
            'customer_details' => [
                'first_name' => $order->nama_pelanggan,
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            return redirect('/kopi/invoice/' . $order->id);
        } catch (\Exception $e) {
            return redirect('/kopi')->with('error', 'Gagal memproses ke Midtrans: ' . $e->getMessage());
        }
    }

    public function invoice($id) {
        $order = Order::findOrFail($id);
        return view('kopi.invoice', compact('order'));
    }
}
