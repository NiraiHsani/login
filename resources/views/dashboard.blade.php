@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold mb-4">
        👋 Selamat Datang, {{ session('nama') }}!
    </h2>
    
    <div class="alert alert-info">
        <strong>Role:</strong> {{ strtoupper(session('role')) }}<br>
        <strong>Username:</strong> {{ session('username') }}
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">📋</div>
                    <h5>Rencana</h5>
                    <a href="{{ route('rencana.index') }}" class="btn btn-primary mt-2">Buka</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">📦</div>
                    <h5>Penerimaan</h5>
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-success mt-2">Buka</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">🍳</div>
                    <h5>Penggunaan</h5>
                    <a href="{{ route('penggunaan.index') }}" class="btn btn-warning mt-2">Buka</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection