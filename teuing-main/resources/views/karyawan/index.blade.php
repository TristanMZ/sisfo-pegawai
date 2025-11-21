@extends('layouts.app')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Karyawan</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('karyawan.create') }}" class="btn btn-primary mb-3">Tambah Karyawan</a>
                
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                     <thead>
    <tr>
        <th>No</th>
        <th>NIP</th>
        <th>Nama</th>
        <th>Gaji</th>
        <th>Alamat</th>
        <th>Jenis Kelamin</th>
        <th>Departemen</th> <!-- 🆕 Tambah ini -->
        <th>Aksi</th>
    </tr>
</thead>
<tbody>
@foreach($karyawan as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->nip }}</td>
    <td>{{ $item->nama_karyawan }}</td>
    <td>Rp {{ number_format($item->gaji_karyawan, 0, ',', '.') }}</td>
    <td>{{ $item->alamat }}</td>
    <td>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
    <td>
        {{ $item->departemen ? $item->departemen->nama_departemen : '-' }}
        <!-- 🆕 Tampilkan nama departemen -->
    </td>
    <td>
        <a href="{{ route('karyawan.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
        <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
</div>
@endsection