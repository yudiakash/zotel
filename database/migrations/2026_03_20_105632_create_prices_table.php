<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Disable FK checks (important if old FK exists)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::dropIfExists('prices');

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rate_plan_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('price', 10, 2);
            $table->timestamps();

            $table->unique(['rate_plan_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};