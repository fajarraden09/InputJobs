@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Master Lowongan (CRUD)</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Tambah Lowongan Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.vacancies.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <select name="dept_id" class="form-control" required>
                                <option value="">Pilih Departemen</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <input type="text" name="posisi" class="form-control" placeholder="Nama Posisi" required>
                        </div>
                        <div class="col-md-2 mb-2">
                            <input type="number" name="quota" class="form-control" placeholder="Kuota" required>
                        </div>
                        <div class="col-md-12 mb-2">
                            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi Pekerjaan"
                                required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-2">Simpan Lowongan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Daftar Lowongan</div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Departemen</th>
                            <th>Posisi</th>
                            <th>Quota</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vacancies as $v)
                            <tr>
                                <td>{{ $v->id }}</td>
                                <td>{{ $v->department->name }}</td>
                                <td>{{ $v->posisi }}</td>
                                <td>{{ $v->quota }}</td>
                                <td>{{ Str::limit($v->deskripsi, 50) }}</td>
                                <td>
                                    <a href="{{ route('admin.vacancies.edit', $v->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.vacancies.destroy', $v->id) }}" method="POST"
                                        style="display:inline-block" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Del</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection