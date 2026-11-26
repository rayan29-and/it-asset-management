
@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kelola Pengguna</h4>
        <p class="text-muted mb-0">
            Kelola akun IT Support dan pantau data aset setiap pengguna.
        </p>
    </div>

    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary px-3">
        <i class="bi bi-person-plus me-1"></i>
        Tambah Pengguna
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="page-card p-3 p-md-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-1">Daftar Akun IT Support</h6>
            <small class="text-muted">
                Total {{ $pengguna->count() }} pengguna terdaftar
            </small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pengguna</th>
                    <th>Username</th>
                    <th>Jumlah Aset</th>
                    <th>Jumlah Kategori</th>
                    <th>Status Akun</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengguna as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </td>

                        <td>{{ $user->username }}</td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $user->aset_count }} Aset
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info-subtle text-info">
                                {{ $user->kategori_aset_count }} Kategori
                            </span>
                        </td>

                        <td>
                            @if ($user->status_akun === 'aktif')
                                <span class="badge bg-success-subtle text-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        
                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                {{-- Edit Pengguna --}}
                                <a href="{{ route('admin.pengguna.edit', $user->id) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Edit Pengguna">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Ubah Status --}}
                                <form action="{{ route('admin.pengguna.status', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Ubah Status">
                                        <i class="bi bi-person-check"></i>
                                    </button>
                                </form>

                                {{-- Hapus Pengguna --}}
                                <form action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}? Seluruh data aset, kategori, dan riwayat maintenance miliknya juga akan terhapus. Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Pengguna">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-people text-muted fs-1"></i>
                            <p class="text-muted mt-2 mb-0">
                                Belum ada akun IT Support.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
