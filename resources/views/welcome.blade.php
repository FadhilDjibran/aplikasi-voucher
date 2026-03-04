<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Voucher</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: var(--color-teal);

            background-image: linear-gradient(rgba(0, 65, 59, 0.85), rgba(0, 65, 59, 0.85)),
                url("{{ asset('storage/img/back.webp') }}");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-teal px-3 py-2 fixed-top">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 d-flex align-items-center">
                <img src="{{ asset('storage/img/logo.webp') }}" alt="Logo" height="40"
                    class="d-inline-block align-text-top me-2">

                Verifikasi Voucher
            </span>

            <div class="d-flex">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-gold">DASHBOARD</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-nav-gold">LOGIN</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5 mb-5">
        <div class="row justify-content-center mt-4">
            <div class="col-md-7 col-lg-5">

                <h2 class="text-center mb-4 header-font"
                    style="color: var(--color-gold); font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
                    Verifikasi Voucher
                </h2>

                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center" role="alert">
                        <span class="fs-4 me-2">✅</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" role="alert">
                        <span class="fs-4 me-2">⚠️</span>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                <div class="card card-modern">
                    <div class="card-body p-4">

                        <div id="reader"
                            style="display:none; margin-bottom:15px; border-radius:10px; border:2px solid var(--color-teal);">
                        </div>

                        <button class="btn btn-scan w-100 mb-4 btn-display py-3 rounded-3 shadow-sm"
                            onclick="startScanner()">
                            📷 SCAN QR CODE
                        </button>

                        <form action="{{ route('verify.voucher') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">NAMA VENDOR</label>
                                <select name="vendor_id" id="vendor_select" class="form-select" required>
                                    <option value="">-- Cari Nama Toko --</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}"
                                            {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }} - {{ $vendor->location }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <hr class="flex-grow-1" style="border-top: 1px dashed #ccc;">
                                <span class="mx-2 small text-muted fw-bold">INPUT KODE</span>
                                <hr class="flex-grow-1" style="border-top: 1px dashed #ccc;">
                            </div>

                            <div id="voucher-container">
                                @php $oldCodes = old('codes', ['']); @endphp
                                @foreach ($oldCodes as $key => $code)
                                    <div class="input-group mb-2 voucher-row" id="row_{{ $key }}">
                                        <span class="input-group-text bg-white text-muted fw-bold"
                                            style="border-color: #ced4da;">{{ $key + 1 }}</span>
                                        <input type="text" name="codes[]" class="form-control voucher-input"
                                            placeholder="Ketik / Scan..." value="{{ $code }}"
                                            style="border-left: 0;">
                                        @if ($key > 0)
                                            <button type="button" class="btn btn-outline-danger"
                                                onclick="removeRow(this)">✕</button>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-add-row w-100 mb-4 py-2 mt-2 rounded-3"
                                id="btn-add-row" onclick="addVoucherField()">
                                + Tambah Kode
                            </button>

                            <button type="submit" class="btn btn-verify w-100 btn-display py-2 rounded-3 shadow">
                                VERIFIKASI VOUCHER
                            </button>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4 footer-text text-white">
                    &copy; {{ date('Y') }} Voucher System
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#vendor_select').select2({
                theme: 'bootstrap-5',
                placeholder: "Cari Nama Toko...",
                width: '100%',
                selectionCssClass: 'py-2'
            });
            checkButtonVisibility();
        });

        const maxFields = 5;
        const container = document.getElementById('voucher-container');
        const addButton = document.getElementById('btn-add-row');

        function addVoucherField(value = "") {
            let currentCount = document.getElementsByClassName('voucher-row').length;
            if (currentCount < maxFields) {
                let newDiv = document.createElement('div');
                newDiv.classList.add('input-group', 'mb-2', 'voucher-row');
                newDiv.innerHTML = `
                    <span class="input-group-text bg-white text-muted fw-bold" style="border-color: #ced4da;">${currentCount + 1}</span>
                    <input type="text" name="codes[]" class="form-control voucher-input" placeholder="Ketik / Scan..." value="${value}" style="border-left: 0;">
                    <button type="button" class="btn btn-outline-danger" onclick="removeRow(this)">✕</button>
                `;
                container.appendChild(newDiv);
                if (value !== "") {
                    highlightInput(newDiv.querySelector('input'));
                }
            } else {
                alert("Maksimal 5 voucher per transaksi.");
            }
            checkButtonVisibility();
        }

        function removeRow(btn) {
            btn.parentElement.remove();
            reorderNumbers();
            checkButtonVisibility();
        }

        function reorderNumbers() {
            let rows = document.getElementsByClassName('voucher-row');
            for (let i = 0; i < rows.length; i++) {
                rows[i].children[0].innerText = (i + 1);
            }
        }

        function checkButtonVisibility() {
            let currentCount = document.getElementsByClassName('voucher-row').length;
            addButton.style.display = (currentCount >= maxFields) ? 'none' : 'block';
        }

        function highlightInput(inputElement) {
            inputElement.classList.add('highlight-gold');
            setTimeout(() => {
                inputElement.classList.remove('highlight-gold');
            }, 800);
        }

        let html5QrcodeScanner;

        function startScanner() {
            document.getElementById('reader').style.display = 'block';
            html5QrcodeScanner = new Html5QrcodeScanner("reader", {
                fps: 10,
                qrbox: 250
            });
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        }

        let isScanning = false;

        function onScanSuccess(decodedText, decodedResult) {
            if (isScanning) {
                return;
            }

            isScanning = true;

            let inputs = document.getElementsByClassName('voucher-input');
            let filled = false;

            for (let i = 0; i < inputs.length; i++) {
                if (inputs[i].value === decodedText) {
                    alert("Kode ini sudah ada di list!");

                    setTimeout(() => {
                        isScanning = false;
                    }, 1500);
                    return;
                }
            }

            for (let i = 0; i < inputs.length; i++) {
                if (inputs[i].value === "") {
                    inputs[i].value = decodedText;
                    if (typeof highlightInput === "function") highlightInput(inputs[i]);
                    filled = true;
                    break;
                }
            }

            if (!filled) {
                if (inputs.length < maxFields) {
                    addVoucherField(decodedText);
                    filled = true;
                } else {
                    alert("Slot kode penuh! Silakan proses dulu.");
                }
            }

            setTimeout(() => {
                isScanning = false;
            }, 1500);
        }

        function onScanFailure(error) {}
    </script>
</body>

</html>
