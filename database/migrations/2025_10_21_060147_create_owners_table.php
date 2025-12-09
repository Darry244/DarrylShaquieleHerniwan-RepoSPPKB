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
        Schema::disableForeignKeyConstraints();

        Schema::create('owners', function (Blueprint $table) {
            // $table->increments('vehicle_id');
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->string('nik');
            $table->integer('age');
            $table->string('vehicle_name');
            $table->string('vehicle_type');
            $table->enum('golongan', ['I', 'II', 'III', 'IV', 'V', 'VI']);
            $table->integer('tax');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
