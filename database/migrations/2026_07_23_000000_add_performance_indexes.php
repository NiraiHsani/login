<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rencana', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('approved_at');
        });

        Schema::table('penerimaan', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('tanggal_penerimaan');
        });

        Schema::table('penggunaan', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('jenis_penggunaan');
            $table->index('completed_at');
        });

        Schema::table('penggunaan_detail', function (Blueprint $table) {
            $table->index(['is_inherited', 'master_bahan_id']);
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->index(['role_target', 'sudah_dibaca', 'created_at']);
        });

        Schema::table('master_bahan', function (Blueprint $table) {
            $table->index(['is_active', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::table('rencana', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex('approved_at');
        });

        Schema::table('penerimaan', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex('tanggal_penerimaan');
        });

        Schema::table('penggunaan', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex('jenis_penggunaan');
            $table->dropIndex('completed_at');
        });

        Schema::table('penggunaan_detail', function (Blueprint $table) {
            $table->dropIndex(['is_inherited', 'master_bahan_id']);
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropIndex(['role_target', 'sudah_dibaca', 'created_at']);
        });

        Schema::table('master_bahan', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'kategori']);
        });
    }
};
