@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Approval Pendaftaran Magang</h3>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mt-3">
            <div class="card-body">
                @if($registrants->isEmpty())
                    <p class="text-center">Tidak ada pendaftar yang menunggu persetujuan.</p>
                @else
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Posisi Dilamar</th>
                                <th>Kampus / Jurusan</th>
                                <th>IPK</th>
                                <th>CV</th>
                                <th>Aksi (Approve/Reject)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registrants as $reg)
                                <tr>
                                    <td>{{ $reg->name }}<br><small>{{ $reg->gender }}</small></td>
                                    <td>{{ $reg->vacancy->posisi }}</td>
                                    <td>{{ $reg->university }}<br><small>{{ $reg->major }}</small></td>
                                    <td>{{ $reg->ipk }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $reg->path_cv) }}" target="_blank"
                                            class="btn btn-sm btn-info">Lihat CV</a>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <form action="{{ route('admin.approval.update', $reg->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="A">
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Terima kandidat ini?')">Approve</button>
                                            </form>

                                            <form action="{{ route('admin.approval.update', $reg->id) }}" method="POST"
                                                class="ms-2">
                                                @csrf
                                                <input type="hidden" name="status" value="R">
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Tolak kandidat ini?')">Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
@endsection