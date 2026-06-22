<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reset_requests', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('user_id');

            $table->string('nama');
            $table->string('nrp');
            $table->string('jabatan');

            $table->string('status')
                ->default('Belum reset');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reset_requests');
    }
};