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
            <h1 class="m-0">Edit Barang</h1>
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
                    <h3><a class="btn btn-primary" href="/barang">kembali</a></h3>
                </div>
                <div class="card-body">
                <form action="{{route('barang.update', $barang->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')



                    <div class="mb-3">
                        <label for="" class="form-label" >Nama HP</label>
                        <input type="text" class="form-control" name="nama_barang" id="" aria-describedby=""
                         placeholder=""  value="{{$barang->nama_barang}}">
                    </div>
                    @error('nama_barang')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror

                     <div class="mb-3">
                        <label for="" class="form-label" >Gambar</label>
                        <br>
                        @if($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" width="100" alt="Gambar Saat Ini"><br>
                        @endif
                        <input type="file" class="form-control" name="gambar" id="" aria-describedby=""
                         placeholder="">
                    </div>
                    @error('gambar')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror


                    <div class="mb-3">
                        <label for="" class="form-label" >Harga</label>
                        <input type="text" class="form-control" name="harga" id="" aria-describedby=""
                         placeholder=""  value="{{$barang->harga}}">
                    </div>
                    @error('harga')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror


                    <div class="mb-3">
                        <label for="" class="form-label" >Stok</label>
                        <input type="text" class="form-control" name="stok" id="" aria-describedby=""
                         placeholder=""  value="{{$barang->stok}}">
                    </div>
                    @error('stok')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror







                    <button class="btn btn-primary" class="submit"> <i class="fas fa-save"></i> Update</button>


                </form>
                </div>
            </div>
        </div>
    </div>
    </section>

  </div>
@endsection
