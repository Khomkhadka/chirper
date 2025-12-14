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
        Schema::create('chirps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constratined()->cascadeOnDelete;
            $table->string('message', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations. mailey china dai sql 
     */
    public function down(): void
    {
        Schema::dropIfExists('chirps');
    }
};
