@extends('layouts.master')
@section('content')


{{-- Sweet Alert 2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if (session('success'))
Swal.fire({
icon: "success",
title: "Berhasil",
text: "{{ session('success') }}",
showConfirmButton: true
});
@elseif (session('error'))
Swal.fire({
icon: "error",
title: "Gagal !",
text: "{{ session('error') }}",
showConfirmButton: true
});
@endif
</script>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Penjualan Table</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->




    <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    @if (session('succes'))
                    <div class="alert alert-info">{{session('succes')}}

                    </div>

                    @endif

                    <h3><a class="btn btn-primary" href="/penjualan/tambah"><i class="fas fa-plus"></i> Tambah Penjualan</a></h3>
                </div>
                <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>

                      <th>No</th>
                      <th>Admin</th>
                      <th>Nama hp</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th>Total</th>
                    <th>Tanggal</th>
                    <th>Diskon</th>
                    <th>Subtotal</th>
                    <th>Metode Pembayaran</th>
                    <th>Action</th>

                    </tr>
                  </thead>
                  <tbody>
                     @foreach ($penjualans as $penjualan)

                    <tr>

                     <td> {{$loop->iteration}}</td>
                     <td> {{$penjualan->user->name}}</td>
                     <td> {{$penjualan->barang->nama_barang}}</td>
                     <td> Rp {{number_format($penjualan->harga, 0, ',', '.')}}</td>
                     <td> {{$penjualan->jumlah}}</td>
                     <td> {{$penjualan->total}}</td>

                     <td> {{$penjualan->tanggal}}</td>
                     <td> {{$penjualan->diskon}}%</td>
                     <td> Rp {{number_format($penjualan->subtotal, 0, ',', '.')}}</td>

                     <td>
                        @if($penjualan->metode_pembayaran == 'transfer_bank')
                            Transfer Bank
                        @elseif($penjualan->metode_pembayaran == 'transfer_ewallet')
                            Transfer E-Wallet
                        @elseif($penjualan->metode_pembayaran == 'tunai')
                            Tunai
                        @else
                            N/A
                        @endif
                     </td>

                     <td>
                        <a class="btn btn-warning" href="{{route('penjualan.edit', $penjualan->id)}}"><i class="fas fa-edit"></i> Edit</a>
                        <a class="btn btn-info" href="{{route('penjualan.print', $penjualan->id)}}" target="_blank">Cetak</a>
                        <form action="{{route('penjualan.destroy', $penjualan->id)}}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('yakin mau dihapus?')"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                     </td>
                     </tr>

                     @endforeach
                  </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    </section>

  </div>
@endsection

