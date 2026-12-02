<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mind_checks', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('feeling');
            $table->unsignedInteger('score')->default(0);
            $table->boolean('want_talk')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mind_checks');
    }
};
