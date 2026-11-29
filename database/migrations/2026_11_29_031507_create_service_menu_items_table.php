<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_menu_id')->constrained('service_menus')->cascadeOnDelete();
            $table->text('content');
            $table->unsignedInteger('order_num')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_menu_items');
    }
};
