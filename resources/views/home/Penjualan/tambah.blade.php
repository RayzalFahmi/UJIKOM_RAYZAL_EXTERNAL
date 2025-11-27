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
            <h1 class="m-0">Tambah Penjualan</h1>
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
                    <h3><a class="btn btn-primary" href="/penjualan">Kembali</a></h3>
                </div>
                <div class="card-body">
                    <form action="{{route('penjualan.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="" class="form-label" >Kasir</label>
                            <select class="form-control" name="admin" required>
                                <option value="">-- Pilih Admin --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('admin')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="" class="form-label" >Nama HP</label>
                            <select class="form-control" name="nama_barang" id="nama_barang" required>
                                <option value="">-- Pilih HP --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" data-harga="{{ $barang->harga }}" data-stok="{{ $barang->stok }}">{{ $barang->nama_barang }} (Stok: {{ $barang->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        @error('nama_barang')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="" class="form-label" >Harga</label>
                            <input type="number" step="0.01" class="form-control" name="harga" id="harga" min="0" readonly required>
                        </div>
                        @error('harga')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="" class="form-label" >Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" id="jumlah" min="1" max="" required>
                        </div>
                        @error('jumlah')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="" class="form-label" >Total</label>
                            <input type="number" step="0.01" class="form-control" name="total" id="total" min="0" readonly required>
                        </div>
                        @error('total')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror








                        <div class="mb-3">
                            <label for="" class="form-label" >Diskon (%)</label>
                            <input type="number" step="0.01" class="form-control" name="diskon" id="diskon" min="0" max="99">
                        </div>
                        @error('diskon')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label for="" class="form-label" >Subtotal</label>
                            <input type="number" step="0.01" class="form-control" name="subtotal" id="subtotal" min="0" readonly>
                        </div>
                        @error('subtotal')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror


                        <div class="mb-3">
                            <label for="" class="form-label" >Metode Pembayaran</label>
                            <select class="form-control" name="metode_pembayaran" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="transfer_bank">Transfer Bank (ALL BANK)</option>

                                <option value="tunai">Tunai</option>
                            </select>
                        </div>
                        @error('metode_pembayaran')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary" id="simpanBtn"> <i class="fas fa-save"></i> Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const namaHpSelect = document.getElementById('nama_barang');
    const hargaInput = document.getElementById('harga');
    const jumlahInput = document.getElementById('jumlah');
    const totalInput = document.getElementById('total');
    const diskonInput = document.getElementById('diskon');
    const subtotalInput = document.getElementById('subtotal');
    const simpanBtn = document.getElementById('simpanBtn');

    // Auto-fill harga dan set max jumlah ketika produk dipilih
    namaHpSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        const stok = selectedOption.getAttribute('data-stok');
        hargaInput.value = harga || '';
        jumlahInput.max = stok || '';
        jumlahInput.value = ''; // Reset jumlah
        calculateSubtotal();
    });

    function calculateSubtotal() {
        const harga = parseFloat(hargaInput.value) || 0;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const diskon = parseFloat(diskonInput.value) || 0;
        if (diskon > 99) {
            Swal.fire({
                icon: 'error',
                title: 'Diskon Tidak Valid',
                text: 'Diskon tidak boleh lebih dari 99%.',
                timer: 3000,
                showConfirmButton: false
            });
            diskonInput.value = 99;
            return;
        }
        const total = harga * jumlah;
        const subtotal = total - (total * diskon / 100);
        subtotalInput.value = subtotal.toFixed(2);
    }

    jumlahInput.addEventListener('input', calculateSubtotal);
    diskonInput.addEventListener('input', calculateSubtotal);
});
</script>
@endsection
