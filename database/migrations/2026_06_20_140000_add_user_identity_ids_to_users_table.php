<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('employee_id')->nullable()->unique()->after('role');
            $table->string('employer_id')->nullable()->unique()->after('employee_id');
        });

        DB::table('users')
            ->where('role', UserRole::Employee->value)
            ->whereNull('employee_id')
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['employee_id' => $this->generateEmployeeIdentityId()]);
                }
            });

        DB::table('users')
            ->where('role', UserRole::Employer->value)
            ->whereNull('employer_id')
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['employer_id' => $this->generateEmployerIdentityId()]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['employee_id', 'employer_id']);
        });
    }

    private function generateEmployeeIdentityId(): string
    {
        return $this->generateIdentityId('EMP');
    }

    private function generateEmployerIdentityId(): string
    {
        return $this->generateIdentityId('EMPLOYER');
    }

    private function generateIdentityId(string $prefix): string
    {
        do {
            $identityId = $prefix.'-'.Str::upper(Str::random(8));
        } while (DB::table('users')->where('employee_id', $identityId)->orWhere('employer_id', $identityId)->exists());

        return $identityId;
    }
};
