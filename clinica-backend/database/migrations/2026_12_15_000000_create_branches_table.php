<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('address');
            $table->string('phone');
            $table->timestamps();
        });

        DB::table('branches')->insert([
            [
                'name' => 'MI DIENTE FELIZ - Av. Alemania Temuco',
                'address' => 'Av. Alemania 999, Ofi 403',
                'phone' => '9 3090 1578',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'MI DIENTE FELIZ - Inglaterra',
                'address' => 'Inglaterra 0895, Loc 101',
                'phone' => '9 4080 3522',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'MI DIENTE FELIZ - Centro Temuco',
                'address' => 'Antonio Varas 687, Ofi 811',
                'phone' => '9 7516 6350',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
