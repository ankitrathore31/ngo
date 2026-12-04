
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_notice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_notice_id')
                  ->constrained('stock_notices')
                  ->cascadeOnDelete();

            $table->string('item_name');
            $table->string('unit')->nullable();

            $table->decimal('rate', 10, 2)->nullable();
            $table->decimal('rate_quantity', 10, 2)->default(1);

            $table->decimal('quantity', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_notice_items');
    }
};
