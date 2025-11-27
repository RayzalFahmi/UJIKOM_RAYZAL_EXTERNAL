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
            <h1 class="m-0">Barang Table</h1>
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

                    <h3><a class="btn btn-primary" href="/barang/tambah"><i class="fas fa-plus"></i> Tambah Barang</a></h3>
                </div>
                <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>

                      <th>No</th>
                      <th>Nama HP</th>
                      <th>Gambar</th>
                      <th>Harga</th>
                      <th>Stok</th>
                      <th>Action</th>

                    </tr>
                  </thead>
                  <tbody>
                     @foreach ($barang as $barang)

                    <tr>

                     <td> {{$loop->iteration}}</td>
                     <td> {{$barang->nama_barang}}</td>
                     <td>
                        @if($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" width="100" alt="Gambar Barang">
                        @else
                            Tidak ada gambar
                        @endif
                     </td>
                     <td> Rp {{number_format($barang->harga, 0, ',', '.')}}</td>
                     <td> {{$barang->stok}}</td>
                     <td>
                        <a class="btn btn-warning" href="{{route('barang.edit', $barang->id)}}"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{route('barang.destroy', $barang->id)}}" method="POST" style="display: inline;">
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
