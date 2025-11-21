@extends('layouts.app')
@section('content')

<form action="{{ route('karyawan.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6>Formulir Edit Karyawan</h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" class="form-control" name="nip" value="{{ $data->nip }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <input type="text" class="form-control" name="nama_karyawan" value="{{ $data->nama_karyawan }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Gaji</label>
                        <input type="number" class="form-control" name="gaji_karyawan" value="{{ $data->gaji_karyawan }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" rows="3" required>{{ $data->alamat }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ $data->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $data->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Departemen</label>
                        <select name="departemen_id" class="form-control">
                            <option value="">-- Pilih Departemen --</option>
                            @foreach($departemen as $dept)
                                <option value="{{ $dept->id }}" {{ $data->departemen_id == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection