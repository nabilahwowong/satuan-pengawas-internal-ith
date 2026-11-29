<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_menus', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->nullable(); // misal: 2.1, 2.2
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->unsignedInteger('order_num')->default(1);
            $table->boolean('sync_work_programs')->default(false); // true untuk Program Kerja Pengawasan
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_menus');
    }
};
