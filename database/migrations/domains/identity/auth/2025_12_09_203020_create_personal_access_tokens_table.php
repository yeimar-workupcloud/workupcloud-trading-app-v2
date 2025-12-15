<?php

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
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->uuid('id')->primary()->comment('Unique identifier for the token');
            $table->nullableUuidMorphs('tokenable'); // Adds tokenable_type and tokenable_id (UUID)
            $table->text('name')->comment('Name of the token (e.g. "My API Key")');
            $table->string('token', 64)->unique()->comment('Hashed token value');
            $table->text('abilities')->nullable()->comment('JSON list of abilities/permissions');
            $table->timestamp('last_used_at')->nullable()->comment('Last time the token was used');
            $table->timestamp('expires_at')->nullable()->index()->comment('Token expiration time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
