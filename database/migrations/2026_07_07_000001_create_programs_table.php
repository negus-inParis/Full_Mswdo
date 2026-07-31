<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Classification
            $table->string('program_type')->nullable();          // e.g. Distribution, Financial, Medical
            $table->string('assistance_mode', 20)->default('household'); // household | individual

            // Status & Priority
            $table->string('status', 20)->default('draft');      // draft | active | closed | archived
            $table->string('priority', 20)->default('normal');   // low | normal | high | urgent

            // Schedule
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('registration_start')->nullable();
            $table->date('registration_end')->nullable();

            // Media & Branding
            $table->string('banner_path')->nullable();           // storage path for banner image
            $table->string('cover_path')->nullable();            // storage path for cover photo
            $table->string('icon')->nullable();                  // Font Awesome class
            $table->string('color', 20)->nullable();             // hex color e.g. #10b981

            // Details
            $table->text('eligibility_notes')->nullable();       // free-form eligibility criteria
            $table->text('requirements')->nullable();            // what documents/items to bring
            $table->decimal('budget', 14, 2)->nullable();        // total program budget

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Indexes for filtering & sorting
            $table->index('status');
            $table->index('program_type');
            $table->index('assistance_mode');
            $table->index('start_date');
            $table->index('end_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
