<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demandes_devis', function (Blueprint $table) {
            $table->id();
            $table->string('client', 200);
            $table->string('ville', 120);
            $table->string('service', 100);
            $table->text('projet');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_devis');
    }
};
