@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Lamar Posisi: {{ $vacancy->posisi }}</div>
                <div class="card-body">

                    {{-- BLOK UNTUK MENAMPILKAN SEMUA ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <p>Mohon periksa kembali data berikut yang harus diisi:</p>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id_lowongan" value="{{ $vacancy->id }}">

                        {{-- 1. NAME --}}
                        <div class="form-group mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 2. GENDER (ENUM) --}}
                        <div class="form-group mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 3. DOB (DATE) --}}
                        <div class="form-group mb-3">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror" 
                                value="{{ old('dob') }}" required>
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 4. ADDRESS --}}
                        <div class="form-group mb-3">
                            <label>Alamat</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 5. NO TELP --}}
                        <div class="form-group mb-3">
                            <label>Nomor Telepon</label>
                            <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" 
                                value="{{ old('no_telp') }}" required>
                            @error('no_telp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 6. UNIVERSITY & 7. MAJOR --}}
                        <div class="row">
                            <div class="col-md-7 form-group mb-3">
                                <label>Universitas</label>
                                <input type="text" name="university" class="form-control @error('university') is-invalid @enderror" 
                                    value="{{ old('university') }}" required>
                                @error('university')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-5 form-group mb-3">
                                <label>Jurusan</label>
                                <input type="text" name="major" class="form-control @error('major') is-invalid @enderror" 
                                    value="{{ old('major') }}" required>
                                @error('major')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- 8. IPK --}}
                        <div class="form-group mb-3">
                            <label>IPK</label>
                            <input type="number" step="0.01" name="ipk"
                                class="form-control @error('ipk') is-invalid @enderror" value="{{ old('ipk') }}"
                                required>
                            @error('ipk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- 9. PATH_CV (FILE) --}}
                        <div class="form-group mb-4">
                            <label>Upload CV (PDF)</label>
                            <input type="file" name="path_cv"
                                class="form-control @error('path_cv') is-invalid @enderror" accept="application/pdf"
                                required>
                            @error('path_cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Kirim Lamaran</button>
                        <a href="/home" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection