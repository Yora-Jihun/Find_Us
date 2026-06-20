<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_user', function (Blueprint $table): void {
            $table->index('user_id', 'company_user_user_id_index');
            $table->index('department_id', 'company_user_department_id_index');
            $table->index('updated_at', 'company_user_updated_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('company_user', function (Blueprint $table): void {
            $table->dropIndex('company_user_updated_at_index');
            $table->dropIndex('company_user_department_id_index');
            $table->dropIndex('company_user_user_id_index');
        });
    }
};
