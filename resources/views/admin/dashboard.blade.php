
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    .admin-header {
        margin-bottom: 25px;
    }

    .admin-title {
        font-size: 26px;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.4px;
    }

    .admin-subtitle {
        font-size: 14px;
        color: #6b7280;
    }

    .admin-stat {
        background: #fff;
        border: 1px solid #e8ecf2;
        border-radius: 15px;
        padding: 21px;
        height: 100%;
        transition: .2s ease;
    }

    .admin-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,.06);
    }

    .admin-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 16px;
    }

    .icon-blue { background: #eaf2ff; color: #0d6efd; }
    .icon-green { background: #eaf8ef; color: #198754; }
    .icon-orange { background: #fff5e6; color: #d97706; }
    .icon-purple { background: #f2eaff; color: #7952b3; }

    .admin-stat-label {
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .admin-stat-number {
        color: #111827;
        font-size: 27px;
        font-weight: 700;
        line-height: 1.2;
    }

    .admin-section {
        background: #fff;
        border: 1px solid #e8ecf2;
        border-radius: 15px;
        padding: 22px;
    }

    .admin-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .admin-section-subtitle {
        color: #9ca3af;
        font-size: 12px;
    }

    .admin-table thead th {
        background: #f8fafc;
        color: #6b7280;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 13px;
        white-space: nowrap;
    }

    .admin-table tbody td {
        font-size: 13px;
        color: #374151;
        padding: 14px 13px;
        vertical-align: middle;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf2ff;
        color: #0d6efd;
        font-weight: 700;
        flex-shrink: 0;
    }

    .account-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #eaf8ef;
        color: #198754;
    }

    .account-status.inactive {
        background: #fff1f2;
        color: #dc3545;
    }

    .admin-empty {
        padding: 35px 15px;
        text-align: center;
        color: #9ca3af;
    }
</style>

<div class="admin-header d-flex flex-wrap justify-content-between
            align-items-center gap-3">

    <div>
        <h4 class="admin-title mb-1">Dashboard Admin</h4>
        <p class="admin-subtitle mb-0">
            Ringkasan pengguna dan pengelolaan aset teknologi informasi.
        </p>
    </div>

    <div class="text-muted small">
        <i class="bi bi-calendar3 me-1"></i>
        {{ now()->translatedFormat('d F Y') }}
    </div>

</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat">
            <div class="admin-stat-icon icon-blue">
                <i class="bi bi-people"></i>
            </div>
            <div class="admin-stat-label">Total Pengguna IT</div>
            <div class="admin-stat-number">
                {{ number_format($totalPengguna) }}
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat">
            <div class="admin-stat-icon icon-green">
                <i class="bi bi-pc-display"></i>
            </div>
            <div class="admin-stat-label">Total Aset</div>
            <div class="admin-stat-number">
                {{ number_format($totalAset) }}
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat">
            <div class="admin-stat-icon icon-orange">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div class="admin-stat-label">Total Kategori</div>
            <div class="admin-stat-number">
                {{ number_format($totalKategori) }}
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="admin-stat">
            <div class="admin-stat-icon icon-purple">
                <i class="bi bi-person-check"></i>
            </div>
            <div class="admin-stat-label">Akun Aktif</div>
            <div class="admin-stat-number">
                {{ number_format($akunAktif) }}
            </div>
        </div>
    </div>

</div>

{{-- MONITORING PENGGUNA --}}
<div class="admin-section">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-2">

        <div>
            <h6 class="admin-section-title">
                Monitoring Aset per Pengguna
            </h6>
            <p class="admin-section-subtitle">
                Informasi jumlah aset dan kategori setiap akun IT Support.
            </p>
        </div>

        <span class="badge text-bg-light border">
            {{ $totalPengguna }} Pengguna
        </span>

    </div>

    <div class="table-responsive">

        <table class="table admin-table align-middle mb-0 mt-3">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pengguna</th>
                    <th>Username</th>
                    <th class="text-center">Jumlah Aset</th>
                    <th class="text-center">Jumlah Kategori</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($pengguna as $index => $user)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <div class="user-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        {{ $user->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $user->email }}
                                    </small>
                                </div>

                            </div>
                        </td>

                        <td>{{ $user->username }}</td>

                        <td class="text-center fw-semibold">
                            {{ number_format($user->aset_count) }}
                        </td>

                        <td class="text-center fw-semibold">
                            {{ number_format($user->kategori_aset_count) }}
                        </td>

                        <td class="text-center">

                            @if ($user->status_akun === 'aktif')
                                <span class="account-status">
                                    Aktif
                                </span>
                            @else
                                <span class="account-status inactive">
                                    Nonaktif
                                </span>
                            @endif

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="admin-empty">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                Belum ada akun IT Support.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
