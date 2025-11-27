<?php

namespace App\Http\Controllers;

use App\Models\barang;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $total_barang = barang::count();


        $total_penjualan = Penjualan::count();


        $total_admin = User::count();


        $total_pendapatan = Penjualan::sum('total');


        $history_keluar = Penjualan::with('barang')->latest()->take(10)->get();

        return view('home.dashboard', compact(
            'total_barang',
            'total_penjualan',
            'total_admin',
            'total_pendapatan',
            'history_keluar'
        ));
    }
}
