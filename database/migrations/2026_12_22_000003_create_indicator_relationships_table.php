<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('indicator_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->restrictOnDelete();
            $table->foreignId('indicator_id')->constrained()->restrictOnDelete();
            $table->decimal('coefficient', 8, 4);
            $table->string('direction', 20);
            $table->string('strength', 20);
            $table->string('time_horizon', 20);
            $table->string('resolution_mode', 20)->default('inherit');
            $table->unsignedInteger('priority')->default(0);
            $table->text('rationale')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['indicator_id', 'market_id', 'status'], 'ir_indicator_market_status_idx');
            $table->index(['valid_from', 'valid_until'], 'ir_validity_idx');
        });

        DB::statement("ALTER TABLE indicator_relationships
            ADD CONSTRAINT ir_coefficient_range_chk CHECK (coefficient >= -1 AND coefficient <= 1)");
        DB::statement("ALTER TABLE indicator_relationships
            ADD CONSTRAINT ir_direction_coefficient_chk CHECK (
                (direction = 'direct' AND coefficient > 0) OR
                (direction = 'inverse' AND coefficient < 0) OR
                (direction = 'neutral' AND coefficient = 0)
            )");
        DB::statement("ALTER TABLE indicator_relationships
            ADD CONSTRAINT ir_validity_range_chk CHECK (
                valid_until IS NULL OR valid_from IS NULL OR valid_until > valid_from
            )");
    }

    public function down(): void
    {
        Schema::dropIfExists('indicator_relationships');
    }
};
