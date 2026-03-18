<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {

            $table->id();

            $table->enum('type', ['long_stay', 'last_minute']);

            $table->integer('days_threshold')->nullable(); // for long stay
            $table->integer('valid_before_days')->nullable(); // for last minute

            $table->decimal('percentage', 5, 2);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
