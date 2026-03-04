<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Voucher;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index() {
        $vendors = Vendor::withCount(['vouchers' => function ($query) {
            $query->where('is_redeemed', true);
        }])->get();

        $totalVouchers = Voucher::count();
        $usedVouchers = Voucher::where('is_redeemed', true)->count();
        $remainingVouchers = $totalVouchers - $usedVouchers;

        return view('admin.dashboard', compact('vendors', 'totalVouchers', 'usedVouchers', 'remainingVouchers'));
    }

    public function storeVendor(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255'
        ]);

        Vendor::create($request->all());

        return back()->with('success', 'Vendor baru berhasil ditambahkan!');
    }

    public function storeVoucher(Request $request) {
        $request->validate([
            'prefix' => 'required|string|max:10',
            'quantity' => 'required|integer|min:1|max:20000',
            'unit_kavling' => 'nullable|string'
        ]);

        $qty = $request->quantity;
        $prefix = strtoupper(trim($request->prefix));

        for ($i = 0; $i < $qty; $i++) {
            do {
                $number = rand(100, 99999);
                $finalCode = $prefix . $number;
            } while (Voucher::where('code', $finalCode)->exists());

            Voucher::create([
                'code' => $finalCode,
                'unit_kavling' => $request->unit_kavling,
                'is_redeemed' => false
            ]);
        }

        return back()->with('success', $qty . ' Voucher berhasil dibuat');
    }

    public function manageVouchers(Request $request) {
        $query = Voucher::with('vendor')->orderBy('created_at', 'desc');

        if($request->has('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        $vouchers = $query->paginate(20);

        return view('admin.vouchers', compact('vouchers'));
    }

    public function updateStatus($id) {
        $voucher = Voucher::findOrFail($id);
        $voucher->is_redeemed = !$voucher->is_redeemed;

        if (!$voucher->is_redeemed) {
            $voucher->vendor_id = null;
            $voucher->redeemed_at = null;
        } else {
            $voucher->redeemed_at = now();
        }

        $voucher->save();
        return back()->with('success', "Status voucher $voucher->code berhasil diubah.");
    }

    public function deleteVoucher($id) {
        Voucher::findOrFail($id)->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }

    public function importCsv(Request $request) {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $handle = fopen($path, "r");
        $firstLine = fgets($handle);
        fclose($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';

        $fileHandle = fopen($path, 'r');
        $importedCount = 0;
        $duplicateCount = 0;
        $rowPosition = 0;

        while (($data = fgetcsv($fileHandle, 1000, $delimiter)) !== FALSE) {
            $rowPosition++;

            if ($rowPosition < 3) continue;

            if (!isset($data[3])) continue;
            $rawCode = $data[3];

            $unitKavling = isset($data[4]) ? trim($data[4]) : null;

            $code = trim($rawCode);
            if (empty($code)) continue;

            if (Voucher::where('code', $code)->exists()) {
                $duplicateCount++;
                continue;
            }

            Voucher::create([
                'code' => $code,
                'unit_kavling' => $unitKavling,
                'is_redeemed' => false
            ]);

            $importedCount++;
        }

        fclose($fileHandle);

        return back()->with('success', "Import Selesai! $importedCount voucher dari kolom D sukses ditambahkan. ($duplicateCount duplikat dilewati).");
    }

    public function vendors(Request $request)
    {
        $query = Vendor::withCount('vouchers');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
        }

        $vendors = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.vendors', compact('vendors'));
    }

    public function updateVendor(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required'
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->update([
            'name' => $request->name,
            'location' => $request->location
        ]);

        return back()->with('success', 'Data Vendor berhasil diperbarui!');
    }

    public function deleteVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->delete();
        return back()->with('success', 'Vendor berhasil dihapus!');
    }
}
