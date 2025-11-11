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
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();

            // --- Authentication Fields (Required for Auth) ---
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable();

            // --- Resume Fields ---
            $table->string('profile_picture')->nullable();
            $table->text('summary_qualifications')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('behance_url')->nullable();

            // Using text/jsonb for multi-line/complex fields
            $table->jsonb('skills')->nullable();
            $table->text('education_details')->nullable();
            $table->text('organizations_details')->nullable();
            $table->text('languages_details')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
