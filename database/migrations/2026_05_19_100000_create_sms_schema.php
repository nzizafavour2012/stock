<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stock Management System (SMS) schema: User (storekeeper), Product_in, Trainer, Stock_Out.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->unique()->after('id');
            });
        }

        if (! Schema::hasTable('product_in')) {
            Schema::create('product_in', function (Blueprint $table) {
                $table->id('product_id');
                $table->string('name');
                $table->text('specification')->nullable();
                $table->string('unit_of_measurement');
                $table->decimal('quantity', 14, 2);
                $table->decimal('unit_price', 14, 2);
                $table->decimal('total_price', 16, 2);
                $table->date('in_date');
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('trainers')) {
            Schema::create('trainers', function (Blueprint $table) {
                $table->id('trainer_id');
                $table->string('trainer_first_name');
                $table->string('trainer_last_name');
                $table->string('trainer_telephone', 32);
                $table->string('trainer_trade');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('stock_out')) {
            Schema::create('stock_out', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('product_in', 'product_id')->cascadeOnDelete();
                $table->foreignId('trainer_id')->constrained('trainers', 'trainer_id')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->date('out_date');
                /** Quantity issued on this line (needed for stock balance reporting). */
                $table->decimal('quantity', 14, 2)->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_out');
        Schema::dropIfExists('product_in');
        Schema::dropIfExists('trainers');

        if (Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('username');
            });
        }
    }
};
