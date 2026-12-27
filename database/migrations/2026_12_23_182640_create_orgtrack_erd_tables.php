
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. LCO_ADMIN
        Schema::create('lco_admins', function (Blueprint $table) {
            $table->id('admin_id');
            $table->string('full_name');
            $table->string('username')->unique();
            $table->string('password_hash');
            $table->timestamps();
        });

        // 2. ORGANIZATION
        Schema::create('organizations', function (Blueprint $table) {
            $table->id('org_id');

            $table->foreignId('admin_id')
                ->constrained('lco_admins', 'admin_id')
                ->restrictOnDelete();

            $table->string('org_name');
            $table->text('description')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        // 3. EVENT_PROPOSAL
        Schema::create('event_proposals', function (Blueprint $table) {
            $table->id('proposal_id');

            $table->foreignId('org_id')
                ->constrained('organizations', 'org_id')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('lco_admins', 'admin_id')
                ->nullOnDelete();

            $table->string('title');
            $table->string('venue');
            $table->date('proposed_date');
            $table->string('status')->default('pending');
            $table->text('remarks')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();
        });

        // 4. OFFICER
        Schema::create('officers', function (Blueprint $table) {
            $table->id('officer_id');

            $table->foreignId('org_id')
                ->constrained('organizations', 'org_id')
                ->restrictOnDelete();

            $table->string('full_name');
            $table->string('position');
            $table->string('contact_no')->nullable();
            $table->timestamps();
        });

        // 5. ORG_ACCOUNT
        Schema::create('org_accounts', function (Blueprint $table) {
            $table->id('account_id');

            $table->foreignId('org_id')
                ->constrained('organizations', 'org_id')
                ->restrictOnDelete();

            $table->string('username')->unique();
            $table->string('password_hash');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. EVENT
        Schema::create('events', function (Blueprint $table) {
            $table->id('event_id');

            $table->foreignId('proposal_id')
                ->unique()
                ->constrained('event_proposals', 'proposal_id')
                ->restrictOnDelete();

            $table->foreignId('org_id')
                ->constrained('organizations', 'org_id')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('venue');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });

        // 7. ATTENDANCE
        Schema::create('attendances', function (Blueprint $table) {
            $table->id('attendance_id');

            $table->foreignId('event_id')
                ->constrained('events', 'event_id')
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('org_accounts', 'account_id')
                ->restrictOnDelete();

            $table->string('student_no');
            $table->string('attendee_name');
            $table->dateTime('time_in')->nullable();
            $table->dateTime('time_out')->nullable();
            $table->string('status')->default('present');
            $table->timestamps();

            $table->index(['event_id', 'student_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('events');
        Schema::dropIfExists('org_accounts');
        Schema::dropIfExists('officers');
        Schema::dropIfExists('event_proposals');
        Schema::dropIfExists('organizations');
        Schema::dropIfExists('lco_admins');
    }
};
