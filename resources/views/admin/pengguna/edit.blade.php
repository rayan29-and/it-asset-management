
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Edit Pengguna</h4>
        <p class="text-muted mb-0">
            Perbarui informasi akun IT Support.
        </p>
    </div>

    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="page-card p-3 p-md-4">
    <form action="{{ route('admin.pengguna.update', $pengguna->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $pengguna->name) }}"
                       placeholder="Masukkan nama lengkap"
                       required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="username" class="form-label">
                    Username <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="username"
                       id="username"
                       class="form-control @error('username') is-invalid @enderror"
                       value="{{ old('username', $pengguna->username) }}"
                       placeholder="Masukkan username"
                       required>

                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">
                    Email <span class="text-danger">*</span>
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $pengguna->email) }}"
                       placeholder="Masukkan alamat email"
                       required>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">
                    Password Baru
                </label>

                <div class="input-group">
                    <input type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Kosongkan jika tidak ingin mengganti">

                    <button class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword('password', 'eyePassword')">
                        <i class="bi bi-eye" id="eyePassword"></i>
                    </button>
                </div>

                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password Baru
                </label>

                <div class="input-group">
                    <input type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru">

                    <button class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword('password_confirmation', 'eyePasswordConfirmation')">
                        <i class="bi bi-eye" id="eyePasswordConfirmation"></i>
                    </button>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.pengguna.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

@endsection
