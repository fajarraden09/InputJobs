@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Lowongan</div>
                <div class="card-body">
                    <form action="{{ route('admin.vacancies.update', $vacancy->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label>Departemen</label>
                            <select name="dept_id" class="form-control" required>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $vacancy->dept_id == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label>Posisi</label>
                            <input type="text" name="posisi" class="form-control" value="{{ $vacancy->posisi }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Quota</label>
                            <input type="number" name="quota" class="form-control" value="{{ $vacancy->quota }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required>{{ $vacancy->deskripsi }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="{{ route('admin.vacancies') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection