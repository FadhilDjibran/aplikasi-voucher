<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();    // Kode Voucher Unik
            $table->string('unit_kavling')->nullable();
            $table->boolean('is_redeemed')->default(false); // Status
            $table->timestamp('redeemed_at')->nullable();   // Waktu dipakai

            //ID Vendor yang menukar
            $table->foreignId('vendor_id')->nullable()->constrained('vendors');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
