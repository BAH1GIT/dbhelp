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
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->string('title',30);
            $table->text('description');
            $table->decimal('budget_min');
            $table->decimal('budget_max')->nullable();
            $table->date('date_limit')->nullable();
            $table->enum('status',['en attente','reception offre','attribuer','completer'])->default('en attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
