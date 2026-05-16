@extends('layouts.master')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah</h6>
    </div>
    <div class="card-body">
        <form action="{{ url('/admin/barang/simpan') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="text" name="stok" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> SIMPAN
            </button>
        </form>
    </div>
</div>
@endsection