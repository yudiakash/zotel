<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('prices', function (Blueprint $table) {

            $table->id();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->date('date');

            $table->decimal('room_only_price', 10, 2);
            $table->decimal('breakfast_price', 10, 2);

            $table->timestamps();

            $table->unique(['room_type_id','date']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};