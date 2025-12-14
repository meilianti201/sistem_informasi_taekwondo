@extends('layouts.app')

@section('title', 'Atur Pelatih Atlet')

@section('content')
    <header class="mb-3">
        <h1 class="h4">Atur Pelatih untuk: {{ $athlete->user->name }}</h1>
    </header>

    <section>
        <div class="card shadow-sm border-success">
            <div class="card-body">
                @include('components.alerts')
                <form action="{{ route('admin.relations.athlete-coach.update', $athlete) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="coach_id" class="form-label">Pilih Pelatih</label>
                        <select id="coach_id" name="coach_id" class="form-select @error('coach_id') is-invalid @enderror">
                            <option value="">Tidak ada (kosongkan)</option>
                            @foreach ($coaches as $coach)
                                <option value="{{ $coach->id }}" @selected(old('coach_id', $athlete->coach_id) == $coach->id)>
                                    {{ $coach->user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('coach_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.relations.athlete-coach.index') }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
