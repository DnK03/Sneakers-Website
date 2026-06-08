<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add stock and a few optional fields if they don't exist yet
        Schema::table('products', function (Blueprint $table) {
            // For SQLite it's safer to add nullable columns first, then populate them.
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->nullable()->after('price');
            }

            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('brand');
            }

            if (!Schema::hasColumn('products', 'size')) {
                $table->string('size')->nullable()->after('price');
            }

            if (!Schema::hasColumn('products', 'color')) {
                $table->string('color')->nullable()->after('size');
            }
        });

        // Populate a safe default for existing rows
        if (app()->runningInConsole()) {
            try {
                \DB::table('products')->whereNull('stock')->update(['stock' => 20]);
            } catch (\Exception $e) {
                // ignore update failures here (e.g. locked DB) — user can run a separate seed or manual update
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'stock')) {
                $table->dropColumn('stock');
            }
            if (Schema::hasColumn('products', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('products', 'size')) {
                $table->dropColumn('size');
            }
            if (Schema::hasColumn('products', 'color')) {
                $table->dropColumn('color');
            }
        });
    }
};
