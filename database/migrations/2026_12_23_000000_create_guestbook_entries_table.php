<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guestbook_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->text('message');
            $table->string('website')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_private')->default(false);
            $table->timestamps();
            $table->index(['is_approved', 'is_private', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guestbook_entries');
    }
};
