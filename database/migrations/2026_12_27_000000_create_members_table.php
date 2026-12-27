<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id('member_id');
            $table->foreignId('org_id')
                ->constrained('organizations', 'org_id')
                ->restrictOnDelete();
            $table->string('student_no');
            $table->string('full_name');
            $table->timestamps();

            $table->unique(['org_id', 'student_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
