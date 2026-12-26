<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_proposals', function (Blueprint $table) {
            $table->index(['status', 'proposed_date'], 'proposals_status_date_index');
            $table->index(['org_id', 'proposed_date'], 'proposals_org_date_index');
        });
    }

    public function down(): void
    {
        Schema::table('event_proposals', function (Blueprint $table) {
            $table->dropIndex('proposals_status_date_index');
            $table->dropIndex('proposals_org_date_index');
        });
    }
};
