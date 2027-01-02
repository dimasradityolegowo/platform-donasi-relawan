<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });
        Schema::create('campaigns', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('title');
            $t->text('description');
            $t->string('photo')->nullable();
            $t->unsignedBigInteger('target_amount');
            $t->unsignedBigInteger('collected_amount')->default(0);
            $t->date('deadline');
            $t->string('status')->default('pending'); // pending, approved, rejected
            $t->timestamps();
        });
        Schema::create('campaign_updates', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('content');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_updates');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('categories');
    }
};
