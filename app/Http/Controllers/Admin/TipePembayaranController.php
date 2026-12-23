<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    // Read
    public function index()
    {
        $paymentTypes = TipePembayaran::orderBy('nama')->get();

        return view('admin.payment-type.index', compact('paymentTypes'));
    }

    // Create
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama',
        ]);

        TipePembayaran::create($data);

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    // Update
    public function update(Request $request, TipePembayaran $paymentType)
    {
        $data = $request->validate([
            // abaikan baris ini sendiri saat cek nama kembar
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama,' . $paymentType->id,
        ]);

        $paymentType->update($data);

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    // Delete
    public function destroy(TipePembayaran $paymentType)
    {
        if ($paymentType->orders()->exists()) {
            return back()->with('error', 'Tipe pembayaran sudah dipakai transaksi, tidak bisa dihapus.');
        }

        $paymentType->delete();

        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
