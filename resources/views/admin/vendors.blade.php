<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Vendor</title>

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
                        <span>🏪 TAMBAH VENDOR BARU</span>
                    </div>
                    <div class="card-body bg-white">
                        <form action="{{ route('admin.vendor.store') }}" method="POST">
                            @csrf
                            <div class="row align-items-end g-2">
                                <div class="col-md-5">
                                    <label class="small fw-bold text-muted mb-1">NAMA TOKO</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Masukkan Nama Toko" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="small fw-bold text-muted mb-1">LOKASI</label>
                                    <input type="text" name="location" class="form-control"
                                        placeholder="Masukkan Lokasi Toko" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-teal w-100 py-2 rounded-3">
                                        SIMPAN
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

        <form action="{{ route('admin.vendors') }}" method="GET" class="mb-4">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text" name="search" class="form-control search-input"
                    placeholder="Cari Nama Toko atau Lokasi..." value="{{ request('search') }}">
                <button class="btn search-btn px-4" type="submit">CARI VENDOR</button>
            </div>
        </form>

        <div class="card card-modern shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">NO</th>
                                <th>NAMA VENDOR</th>
                                <th>LOKASI</th>
                                <th class="text-center">TOTAL VOUCHER</th>
                                <th class="text-center pe-4">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vendors as $key => $vendor)
                                <tr>
                                    <td class="fw-bold ps-4 text-muted">
                                        {{ $loop->iteration + $vendors->firstItem() - 1 }}</td>
                                    <td class="fw-bold text-dark fs-5">{{ $vendor->name }}</td>
                                    <td class="text-muted">{{ $vendor->location }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-secondary rounded-pill px-3">{{ $vendor->vouchers_count }}
                                            Pcs</span>
                                    </td>
                                    <td class="text-center pe-4 text-nowrap">
                                        <button class="btn btn-sm btn-outline-warning fw-bold me-1"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            data-id="{{ $vendor->id }}" data-name="{{ $vendor->name }}"
                                            data-location="{{ $vendor->location }}">
                                            ✏️ EDIT
                                        </button>

                                        <form action="{{ route('admin.vendor.delete', $vendor->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin hapus vendor ini? Data voucher terkait mungkin ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger fw-bold">🗑️ HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted fst-italic">
                                        Tidak ada data vendor ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-3 bg-white border-top">
                    {{ $vendors->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title fw-bold header-font text-dark">✏️ EDIT DATA VENDOR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">NAMA TOKO</label>
                            <input type="text" name="name" id="modalName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">LOKASI</label>
                            <input type="text" name="location" id="modalLocation" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-teal">SIMPAN PERUBAHAN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk menangani Modal Edit (Mengisi data otomatis ke form)
        var editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var name = button.getAttribute('data-name');
            var location = button.getAttribute('data-location');

            var modalName = editModal.querySelector('#modalName');
            var modalLocation = editModal.querySelector('#modalLocation');
            var editForm = editModal.querySelector('#editForm');

            modalName.value = name;
            modalLocation.value = location;
            // Update action URL form sesuai ID vendor
            editForm.action = '/admin/vendors/update/' + id;
        });
    </script>

</body>

</html>
