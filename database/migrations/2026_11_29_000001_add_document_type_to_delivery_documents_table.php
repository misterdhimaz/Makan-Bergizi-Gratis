<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_documents', function (Blueprint $table): void {
            if (! Schema::hasColumn('delivery_documents', 'document_type')) {
                $table->string('document_type', 40)->default('surat_jalan')->after('delivery_route_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('delivery_documents', function (Blueprint $table): void {
            if (Schema::hasColumn('delivery_documents', 'document_type')) {
                $table->dropColumn('document_type');
            }
        });
    }
};
