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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('tagline')->nullable()->after('slug');
            $table->string('status')->default('Completed')->after('jenis');
            $table->string('duration')->nullable()->after('tahun');
            $table->string('client')->nullable()->after('konteks');
            $table->json('key_features')->nullable()->after('solusi');
            $table->json('team_members')->nullable()->after('kontribusi');
            $table->text('impact')->nullable()->after('key_features');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'tagline',
                'status',
                'duration',
                'client',
                'key_features',
                'team_members',
                'impact',
            ]);
        });
    }
};
