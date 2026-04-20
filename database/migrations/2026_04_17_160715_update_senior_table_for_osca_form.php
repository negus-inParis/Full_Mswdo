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
        Schema::table('senior', function (Blueprint $table) {
            $table->date('date_of_registration')->nullable();
            $table->string('height')->nullable();
            $table->string('citizenship')->default('Filipino');
            $table->string('place_of_birth')->nullable();
            $table->string('weight')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('skills')->nullable();
            $table->string('occupation')->nullable();
            $table->string('annual_income')->nullable();
            $table->string('tin')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('spouse_occupation')->nullable();
            $table->string('spouse_address')->nullable();
            $table->date('last_renewal_date')->nullable();
        });

        Schema::create('senior_family_compositions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('senior_id');
            $table->string('name');
            $table->integer('age')->nullable();
            $table->string('sex')->nullable();
            $table->string('status')->nullable();
            $table->string('relationship')->nullable();
            $table->string('education')->nullable();
            $table->timestamps();
            
            $table->foreign('senior_id')->references('senior_id')->on('senior')->onDelete('cascade');
        });

        Schema::create('senior_organizations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('senior_id');
            $table->string('name')->nullable();
            $table->string('position')->nullable();
            $table->string('period')->nullable();
            $table->timestamps();
            
            $table->foreign('senior_id')->references('senior_id')->on('senior')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('senior_organizations');
        Schema::dropIfExists('senior_family_compositions');
        
        Schema::table('senior', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_registration',
                'height',
                'citizenship',
                'place_of_birth',
                'weight',
                'educational_attainment',
                'skills',
                'occupation',
                'annual_income',
                'tin',
                'spouse_name',
                'spouse_occupation',
                'spouse_address',
                'last_renewal_date'
            ]);
        });
    }
};
