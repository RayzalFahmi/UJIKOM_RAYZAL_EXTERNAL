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
            <h1 class="m-0">Edit Data Admin</h1>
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
                    <h3><a class="btn btn-primary" href="/user">Kembali</a></h3>
                </div>
                <div class="card-body">
                <form action="{{ route('user.update', $user->id) }}" method="POST">

                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label" >Name</label>
                        <input type="text" class="form-control" name="name" id="" aria-describedby=""
                         placeholder=""  value="{{$user->name}}">
                    </div>
                    @error('name')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror


                    <div class="mb-3">
                        <label for="" class="form-label" >Email</label>
                        <input type="text" class="form-control" name="email" id="" aria-describedby=""
                         placeholder=""  value="{{$user->email}}">
                    </div>
                    @error('email')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror


                    <div class="mb-3">
                        <label for="" class="form-label" >Password</label>
                        <input type="password" class="form-control" name="password" id="" aria-describedby=""
                         placeholder="" >
                    </div>
                    @error('password')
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
