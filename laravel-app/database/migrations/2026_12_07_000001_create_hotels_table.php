<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 120);
            $table->string('ville', 100);
            $table->unsignedTinyInteger('etoiles')->default(3);
            $table->decimal('prix_nuit', 8, 2);
            $table->string('description', 255);
            $table->string('emoji', 8)->default('🏨');
            $table->string('couleur', 7)->default('#0d6efd');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
