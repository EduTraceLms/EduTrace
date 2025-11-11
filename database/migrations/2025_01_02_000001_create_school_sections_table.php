<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('standard_id');
            $table->string('section_name', 100);
            $table->unsignedInteger('sequence_no')->default(1);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->foreign('school_id')->references('school_id')->on('schools')->onDelete('cascade');
            $table->foreign('standard_id')->references('std_id')->on('school_standards')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_sections');
    }
};


