@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('user-management.index') }}" class="btn btn-outline-warning btn-sm mb-2">
            ← Kembali
        </a>
        <h2 class="fw-bold">➕ Tambah User Baru</h2>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <form action="{{ route('user-management.store') }}" method="POST">
                    @csrf

                    {{-- Alert Validasi Error --}}
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ❌ Mohon periksa kembali inputan kamu!
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">👤 Nama</label>
                        <input type="text" class="form-control" name="name"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">🎓 NPM</label>
                        <input type="text" class="form-control" name="npm"
                            placeholder="Masukkan NPM"
                            value="{{ old('npm') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">🏫 Kelas</label>
                        <select class="form-select" name="kelas_id" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach ($kelas as $k)
                            <option value="{{ $k->id }}"
                                {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-bold">
                            💾 Simpan Data
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>
@endsection