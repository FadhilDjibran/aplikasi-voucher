<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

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
                <a href="{{ route('admin.vouchers') }}" class="btn btn-nav-gold">MANAJEMEN KODE</a>
                <a href="{{ route('admin.vendors') }}" class="btn btn-nav-gold">MANAJEMEN VENDOR</a>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-nav-gold">HALAMAN UTAMA</a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-nav-danger">LOGOUT</button>
                </form>
            </div>

        </div>
    </nav>

    <div class="container mt-5 pt-5">

        <div class="row mb-5 mt-3 g-3">
            <div class="col-md-4">
                <div class="card stat-card bg-teal-light p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75 fw-bold text-uppercase">Total Voucher</div>
                            <div class="stat-value text-white">{{ $totalVouchers }}</div>
                        </div>
                        <div class="fs-1 opacity-50">🎫</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card bg-gold p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small fw-bold text-uppercase text-teal">Sudah Ditukar</div>
                            <div class="stat-value text-teal">{{ $usedVouchers }}</div>
                        </div>
                        <div class="fs-1 text-teal opacity-50">✅</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card bg-teal-light p-3" style="border-color: var(--color-gold);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small opacity-75 fw-bold text-uppercase" style="color: var(--color-gold);">Belum
                                Dipakai</div>
                            <div class="stat-value" style="color: var(--color-gold);">{{ $remainingVouchers }}</div>
                        </div>
                        <div class="fs-1 opacity-50" style="color: var(--color-gold);">⏳</div>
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

        <div class="row justify-content-center">
            <div class="col-md-8 mb-5">
                <div class="card card-form h-100 shadow">
                    <div class="card-header-custom header-font text-center">
                        🎟️ Generate Kode Voucher
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.storeVoucher') }}" method="POST">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label text-muted small fw-bold">PREFIX</label>
                                    <input type="text" name="prefix" class="form-control"
                                        placeholder="Masukkan Prefix" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label text-muted small fw-bold">UNIT KAVLING</label>
                                    <input type="text" name="unit_kavling" class="form-control"
                                        placeholder="Masukkan Unit">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label text-muted small fw-bold">JUMLAH KODE</label>
                                    <input type="number" name="quantity" class="form-control" value="50"
                                        min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-teal w-100 py-2 rounded-3">GENERATE</button>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <small class="text-muted">Hasil: <b>TEST37789</b> (Unit: A1)</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-form shadow">
            <div class="card-header-custom header-font border-0 pb-0">
                📊 Laporan Penukaran Vendor
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">NO</th>
                                <th class="py-3">NAMA VENDOR</th>
                                <th class="py-3">LOKASI</th>
                                <th class="text-center py-3 pe-4">TOTAL DITUKAR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vendors as $key => $vendor)
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">{{ $key + 1 }}</td>
                                    <td class="fw-bold text-dark">{{ $vendor->name }}</td>
                                    <td class="small text-muted">{{ $vendor->location }}</td>
                                    <td class="text-center pe-4">
                                        <span class="badge bg-teal-light text-teal fs-6 rounded-pill px-3"
                                            style="background-color: var(--color-teal); color: white !important;">
                                            {{ $vendor->vouchers_count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data vendor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
