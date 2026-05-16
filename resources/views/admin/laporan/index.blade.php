@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <p>ini adalah halaman laporan</p>
        <a href="{{ url('/admin/laporan/barang') }}" class="btn btn-primary" target="_blank">
            CETAK LAPORAN BARANG
        </a>
    </div>
</div>
@endsection