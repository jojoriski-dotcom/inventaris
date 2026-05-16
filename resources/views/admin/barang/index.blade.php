@extends('layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Barang</h1>
    <a href="{{ url('/admin/barang/tambah') }}" class="btn btn-primary btn-circle btn-lg">
        <i class="fas fa-plus"></i>
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-secondary">Menampilkan Data Barang</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KODE</th>
                        <th>NAMA BARANG</th>
                        <th>STOK</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $key => $d)
                    <tr>
                        <td>{{ $data->firstItem() + $key }}</td>
                        <td>{{ $d->kode }}</td>
                        <td>{{ $d->nama }}</td>
                        <td>{{ $d->stok }}</td>
                        <td>
                            <a href="{{ url('/admin/barang/edit/'.$d->id) }}" class="btn btn-success btn-circle btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ url('/admin/barang/delete/'.$d->id) }}" class="btn btn-danger btn-circle btn-sm" onclick="return confirm('Yakin ingin di hapus?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $data->links() }}
        </div>
    </div>
</div>
@endsection