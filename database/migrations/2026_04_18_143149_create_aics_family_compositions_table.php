<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aics_family_compositions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aics_id');
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('sex')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('relationship')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('aics_id')->references('aics_id')->on('aics')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aics_family_compositions');
    }
};
