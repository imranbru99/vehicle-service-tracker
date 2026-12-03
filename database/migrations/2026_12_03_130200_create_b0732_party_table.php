<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0732_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('contact_name');
            $table->date('opened_on')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->date('renewal_on')->nullable();
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0732_party');
    }
};
