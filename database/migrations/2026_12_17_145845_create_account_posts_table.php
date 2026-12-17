<?php

use App\Enums\PostStatusEnum;
use App\Models\Game;
use App\Models\User;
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
        Schema::create('account_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Game::class);
            $table->string('title');
            $table->decimal('price_lkr', 10, 2);
            $table->string('login_type');
            $table->string('game_attribute_value')->nullable();
            $table->text('description');
            $table->json('images')->nullable();
            $table->string('whatsapp_contact', 20);
            $table->tinyInteger('status')->default(PostStatusEnum::PENDING->value);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_until')->nullable();
            $table->integer('reports_count')->default(0);
            $table->timestamps();

            $table->index(['game_id', 'status']);
            $table->index(['is_featured', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_posts');
    }
};
