<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\User;
use App\Models\barang;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans = Penjualan::with('user', 'barang')->get();
        return view('home.penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $barangs = barang::all();
        return view('home.penjualan.tambah', compact('users', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'admin' => 'required|exists:users,id',
            'nama_barang' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
           
            'diskon' => 'nullable|numeric|min:0|max:99',
            'metode_pembayaran' => 'required|in:transfer_bank,transfer_ewallet,tunai', // Validasi metode pembayaran

        ]);

        // Validasi harga sesuai dengan database
        $barang = barang::findOrFail($request->nama_barang);
        if ($request->harga != $barang->harga) {
            return redirect()->back()->withInput()->withErrors(['harga' => 'Harga tidak sesuai dengan harga produk.']);
        }

        // Validasi stok
        if ($request->jumlah > $barang->stok) {
            return redirect()->back()->withInput()->withErrors(['jumlah' => 'Jumlah melebihi stok yang tersedia. Stok tersedia: ' . $barang->stok]);
        }

        $harga = $request->harga;
        $jumlah = $request->jumlah;
        $diskon = $request->diskon ?? 0;
        $total = $harga * $jumlah;
        $subtotal = $total - ($total * $diskon / 100);

        Penjualan::create([
            'admin' => $request->admin,
            'nama_barang' => $request->nama_barang,
            'harga' => $harga,
            'jumlah' => $jumlah,
            'total' => $total,

            'tanggal' => now()->toDateString(),
            'diskon' => $diskon,
            'subtotal' => $subtotal,
            'metode_pembayaran' => $request->metode_pembayaran, // Simpan metode pembayaran
        ]);

        // Kurangi stok barang
        $barang->stok -= $jumlah;
        $barang->save();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $users = User::all();
        $barangs = barang::all();
        return view('home.penjualan.edit', compact('penjualan', 'users', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'admin' => 'required|exists:users,id',
            'nama_barang' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'total' => 'required|integer',
            'diskon' => 'nullable|numeric|min:0|max:99',
             'metode_pembayaran' => 'required|in:transfer_bank,transfer_ewallet,tunai', // Validasi metode pembayaran
        ]);

        $harga = $request->harga;
        $jumlah = $request->jumlah;
        $diskon = $request->diskon ?? 0;
        $subtotal = ($harga * $jumlah) - (($harga * $jumlah) * $diskon / 100);

        $penjualan = Penjualan::findOrFail($id);

        $penjualan->update([
            'admin' => $request->admin,
            'nama_barang' => $request->nama_barang,
            'harga' => $harga,
            'jumlah' => $jumlah,
            'total' => $total,
            'tanggal' => now()->toDateString(),
            'diskon' => $diskon,
            'subtotal' => $subtotal,
             'metode_pembayaran' => $request->metode_pembayaran, // Update metode pembayaran

        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $barang = $penjualan->barang;
        $barang->stok += $penjualan->jumlah;
        $barang->save();
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

    /**
     * Print the receipt for the specified resource.
     */
    public function print(string $id)
    {
        $penjualan = Penjualan::with('user', 'barang')->findOrFail($id);
        return view('home.penjualan.print', compact('penjualan'));
    }
}
