<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->index(['is_visible', 'tahun'], 'projects_visible_tahun_idx');
            $table->index('jenis', 'projects_jenis_idx');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->index('urutan', 'experiences_urutan_idx');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->index('order', 'skills_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_visible_tahun_idx');
            $table->dropIndex('projects_jenis_idx');
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->dropIndex('experiences_urutan_idx');
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex('skills_order_idx');
        });
    }
};
