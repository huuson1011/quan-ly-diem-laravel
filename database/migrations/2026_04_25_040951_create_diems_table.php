<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('diems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nguyen_huu_son_id')->constrained('nguyen_huu_sons')->onDelete('cascade');
            $table->string('ten_mon_hoc');
            $table->float('diem_so');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diems');
    }
};
