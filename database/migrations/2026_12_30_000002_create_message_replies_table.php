<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->string('access_token', 64)->nullable()->unique()->after('ip_address');
        });

        Schema::create('message_replies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('contact_message_id')
                ->constrained('contact_messages')
                ->cascadeOnDelete();
            $table->string('sender_type', 20); // 'customer' or 'admin'
            $table->string('sender_name', 120);
            $table->text('body');
            $table->timestamps();

            $table->index(['contact_message_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_replies');

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropColumn('access_token');
        });
    }
};
