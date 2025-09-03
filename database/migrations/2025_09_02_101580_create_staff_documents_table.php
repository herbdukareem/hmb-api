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
        Schema::create('staff_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->enum('document_type', [
                'birth_certificate',
                'primary_school_cert',
                'secondary_school_cert',
                'first_degree',
                'highest_qualification',
                'professional_qualification_cert',
                'license',
                'promotion_letter',
                'leave_approval_letter'
            ]);
            $table->string('document_name');
            $table->string('file_url');
            $table->integer('file_size')->nullable();
            $table->string('file_type')->nullable();
            $table->string('uploaded_by');
            $table->boolean('verified')->default(false);
            $table->string('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_documents');
    }
};
