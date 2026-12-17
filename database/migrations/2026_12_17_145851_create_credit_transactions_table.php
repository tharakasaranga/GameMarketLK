<?php

use App\Enums\TransactionStatusEnum;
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
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('amount_lkr', 10, 2);
            $table->integer('credits_added');
            $table->string('receipt_url')->nullable(); // Cloudinary Receipt URL
            $table->string('reference_note')->nullable();
            // $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->tinyInteger('status')->default(TransactionStatusEnum::PENDING->value);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_transactions');
    }
};
