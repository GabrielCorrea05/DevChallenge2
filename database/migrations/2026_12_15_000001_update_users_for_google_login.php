<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasAvatar = Schema::hasColumn('users', 'avatar');

        Schema::table('users', function (Blueprint $table) use ($hasAvatar) {
            $table->string('password')->nullable()->change();

            if (! $hasAvatar) {
                $table->string('avatar')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Las cuentas de Google existentes necesitan conservar su acceso sin contraseña.
    }
};
