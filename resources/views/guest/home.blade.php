@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Lowongan Magang</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($vacancies as $v)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $v->posisi }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $v->department->name }}</h6>
                    <p class="card-text">{{ $v->deskripsi }}</p>
                    <p class="text-info">Quota: {{ $v->quota }}</p>
                    <a href="{{ route('apply.show', $v->id) }}" class="btn btn-primary">Lamar Sekarang</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection