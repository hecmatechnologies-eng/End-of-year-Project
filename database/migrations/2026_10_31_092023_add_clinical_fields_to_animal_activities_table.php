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
        Schema::table('animal_activities', function (Blueprint $table) {
            $table->string('disease')->nullable()->after('type');
            $table->string('drug_administered')->nullable()->after('disease');
            $table->string('dosage')->nullable()->after('drug_administered');
            $table->date('next_due_date')->nullable()->after('occurred_on');
            $table->string('administered_by')->nullable()->after('amount');
            $table->string('batch_number')->nullable()->after('administered_by');
            $table->json('metadata')->nullable()->after('notes');

            $table->index(['next_due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animal_activities', function (Blueprint $table) {
            $table->dropIndex(['next_due_date']);

            $table->dropColumn([
                'disease',
                'drug_administered',
                'dosage',
                'next_due_date',
                'administered_by',
                'batch_number',
                'metadata',
            ]);
        });
    }
};
