@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Ubah Pengguna</h1>
    </header>
    <section>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                @include('components.alerts')
                <form action="{{ route('admin.users.update', $user) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" id="name" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="role" class="form-label">Peran</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror"
                                required>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                                <option value="pelatih" @selected(old('role', $user->role) === 'pelatih')>Pelatih</option>
                                <option value="atlet" @selected(old('role', $user->role) === 'atlet')>Atlet</option>
                                <option value="orang_tua" @selected(old('role', $user->role) === 'orang_tua')>Orang Tua</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label">Kata Sandi (opsional)</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Biarkan kosong jika tidak diubah">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
