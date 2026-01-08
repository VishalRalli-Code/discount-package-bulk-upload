<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
{
    Schema::create('images', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')
              ->nullable()
              ->constrained()
              ->cascadeOnDelete();

        $table->string('path');
        $table->boolean('is_primary')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('images');
    }
};
