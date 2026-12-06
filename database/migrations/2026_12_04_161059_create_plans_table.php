
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            // Informasi paket
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Harga dan jenis pembayaran
            $table->unsignedBigInteger('price')->default(0);
            $table->string('billing_type')->default('free');

            // Masa berlaku langganan
            $table->unsignedInteger('duration_days')->nullable();

            // Batas fasilitas paket
            $table->unsignedInteger('property_limit')->default(1);
            $table->unsignedInteger('listing_duration_days')->default(60);
            $table->unsignedInteger('boost_quota')->default(0);

            // Pengaturan paket
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
