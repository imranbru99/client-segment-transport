<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0491_record', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code');
            $table->string('plate_no');
            $table->boolean('delivered')->default(false);
            $table->date('due_on')->nullable();
            $table->unsignedInteger('quantity_count')->default(0);
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0491_record');
    }
};
