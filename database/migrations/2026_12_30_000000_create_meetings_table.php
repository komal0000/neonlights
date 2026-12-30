<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->dateTime('starts_at')->unique(); // one booking for each time, even if two people send at once
            $table->string('name', 100);
            $table->string('phone', 30);
            $table->string('email', 150)->index();
            $table->text('message')->nullable();
            $table->string('meeting_url', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
