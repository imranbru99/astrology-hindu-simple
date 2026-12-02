<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jyotish_notes', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('birth_label');
            $table->date('asked_on')->nullable();
            $table->string('question');
            $table->string('rashi');
            $table->boolean('follow_up')->default(false);
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jyotish_notes');
    }
};
