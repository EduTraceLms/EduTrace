<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_standards', function (Blueprint $table) {
            $table->unsignedBigInteger('std_id', true);
            $table->unsignedBigInteger('school_id');
            $table->string('standard_name');
            $table->string('section')->nullable();
            $table->unsignedInteger('sequence_no')->default(1);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->primary('std_id');
            $table->foreign('school_id')->references('school_id')->on('schools')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_standards');
    }
};


