<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Voucher</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>

<body class="admin-body">
    <nav class="navbar navbar-teal px-3 py-2 fixed-top">
        <div class="container-fluid">

            <span class="navbar-brand mb-0 d-flex align-items-center">
                <img src="{{ asset('storage/img/logo.webp') }}" alt="Logo" height="40"
                    class="d-inline-block align-text-top me-2">
                VOUCHER SYSTEM ADMIN
            </span>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-gold">
                    ← DASHBOARD
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-nav-danger">LOGOUT</button>
                </form>
            </div>

        </div>
    </nav>

    <div class="container mt-5 pt-5">

        <div class="row mb-4 mt-3">
            <div class="col-md-12">
                <div class="card card-modern">
                    <div class="card-header-gold d-flex justify-content-between align-items-center">
                        <span>📥 IMPORT KODE</span>
                    </div>
                    <div class="card-body bg-white">
                        <form action="{{ route('admin.importCsv') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row align-items-center g-2">
                                <div class="col-md-8">
                                    <input type="file" name="csv_file" class="form-control" required>
                                    <small class="text-muted d-block mt-1 fst-italic">
                                        Format: File CSV
                                    </small>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-teal w-100 py-2 rounded-3">
                                        UPLOAD & IMPORT
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <span class="fs-4 me-2">✅</span>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.vouchers') }}" method="GET" class="mb-4">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text" name="search" class="form-control search-input"
                    placeholder="Cari Kode Voucher..." value="{{ request('search') }}">
                <button class="btn search-btn px-4" type="submit">CARI KODE</button>
            </div>
        </form>

        <div class="card card-modern shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">KODE VOUCHER</th>
                                <th>UNIT KAVLING</th>
                                <th>STATUS</th>
                                <th>DIPAKAI DI</th>
                                <th>WAKTU</th>
                                <th class="text-center pe-4">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($vouchers as $voucher)
                                <tr>
                                    <td class="fw-bold ps-4 font-monospace text-dark fs-5">{{ $voucher->code }}</td>

                                    <td class="fw-bold text-primary">
                                        {{ $voucher->unit_kavling ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($voucher->is_redeemed)
                                            <span class="badge bg-danger rounded-pill px-3">TERPAKAI</span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-3">TERSEDIA</span>
                                        @endif
                                    </td>
                                    <td class="small fw-bold text-muted">{{ $voucher->vendor->name ?? '-' }}</td>
                                    <td class="small text-muted text-nowrap">{{ $voucher->redeemed_at ?? '-' }}</td>
                                    <td class="text-center pe-4 text-nowrap">
                                        <form action="{{ route('admin.voucher.status', $voucher->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @if ($voucher->is_redeemed)
                                                <button class="btn btn-sm btn-outline-success fw-bold"
                                                    title="Reset jadi tersedia">♻️ RESET</button>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary fw-bold"
                                                    title="Kunci manual">🔒 KUNCI</button>
                                            @endif
                                        </form>

                                        <form action="{{ route('admin.voucher.delete', $voucher->id) }}" method="POST"
                                            class="d-inline ms-1" onsubmit="return confirm('Yakin hapus kode ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger fw-bold">🗑️ HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted fst-italic">
                                        Tidak ada data voucher ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-white border-top">
                    {{ $vouchers->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
