<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    public function index() {
        $vendors = Vendor::all();
        return view('welcome', compact('vendors'));
    }

    public function verify(Request $request) {
        $request->validate([
            'vendor_id' => 'required',
            'codes' => 'required|array',
        ]);

        $inputCodes = array_filter($request->codes, function($value) {
            return !is_null($value) && $value !== '';
        });

        if (empty($inputCodes)) {
            return back()->with('error', 'Mohon isi minimal satu kode voucher!')->withInput();
        }

        $foundVouchers = Voucher::whereIn('code', $inputCodes)->get();

        $foundCodesList = $foundVouchers->pluck('code')->toArray();

        $invalidCodes = array_diff($inputCodes, $foundCodesList);

        if (!empty($invalidCodes)) {
            $errorMsg = implode(', ', $invalidCodes);

            return back()
                ->with('error', 'Gagal! Kode berikut TIDAK DITEMUKAN: ' . $errorMsg)
                ->withInput();
        }

        $alreadyRedeemed = $foundVouchers->where('is_redeemed', true);

        if ($alreadyRedeemed->count() > 0) {
            $usedCodesMsg = $alreadyRedeemed->pluck('code')->implode(', ');

            return back()
                ->with('error', 'Gagal! Kode berikut SUDAH PERNAH DIPAKAI: ' . $usedCodesMsg)
                ->withInput();
        }

        DB::transaction(function () use ($foundVouchers, $request) {
            foreach ($foundVouchers as $voucher) {
                $voucher->update([
                    'is_redeemed' => true,
                    'redeemed_at' => now(),
                    'vendor_id' => $request->vendor_id
                ]);
            }
        });

        return back()->with('success', 'Berhasil! ' . $foundVouchers->count() . ' voucher valid dan telah ditukar.')
                    ->withInput(['vendor_id' => $request->vendor_id]);
    }
}
