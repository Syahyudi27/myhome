
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('houses', function (Blueprint $table) {

            // Statistik properti
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('favorites_count')->default(0);
            $table->unsignedBigInteger('contacts_count')->default(0);

            // Status properti
            $table->boolean('is_featured')->default(false);

            // Informasi kontak
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 20)->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('houses', function (Blueprint $table) {

            $table->dropColumn([
                'views',
                'favorites_count',
                'contacts_count',
                'is_featured',
                'contact_name',
                'contact_phone',
            ]);

        });
    }
};
