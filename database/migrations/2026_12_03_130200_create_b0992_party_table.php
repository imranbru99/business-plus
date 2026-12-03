<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0992_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('phone_no');
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->date('since_on')->nullable();
            $table->boolean('credit_ok')->default(false);
            $table->date('due_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0992_party');
    }
};
