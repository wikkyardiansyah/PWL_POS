@extends('layouts.template')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ $page->title }}</h3>
    </div>
    <div class="card-body">
        @empty($supplier)
            <div class="alert alert-danger">Data tidak ditemukan.</div>
            <a href="{{ url('supplier') }}" class="btn btn-default">Kembali</a>
        @else
            <form method="POST" action="{{ url('/supplier/' . $supplier->supplier_id) }}">
                @csrf
                @method('PUT') <!-- SANGAT PENTING: Untuk route Update -->

                <div class="form-group">
                    <label>Kode Supplier</label>
                    <input type="text" class="form-control" name="supplier_kode" value="{{ old('supplier_kode', $supplier->supplier_kode) }}" required>
                    @error('supplier_kode') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Nama Supplier</label>
                    <input type="text" class="form-control" name="supplier_nama" value="{{ old('supplier_nama', $supplier->supplier_nama) }}" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" class="form-control" name="supplier_alamat" value="{{ old('supplier_alamat', $supplier->supplier_alamat) }}" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    <a class="btn btn-sm btn-default" href="{{ url('supplier') }}">Kembali</a>
                </div>
            </form>
        @endempty
    </div>
</div>
@endsection