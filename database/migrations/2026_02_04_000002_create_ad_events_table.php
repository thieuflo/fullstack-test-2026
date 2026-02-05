<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $table->string('event_type'); // 'click' | 'impression'
            $table->timestamp('created_at')->useCurrent();

            $table->index(['ad_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_events');
    }
};
