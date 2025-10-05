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
        Schema::create('mutation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mutation_request_id')->constrained('mutation_requests')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items');
            $table->unsignedInteger('quantity_requested');
            $table->unsignedInteger('quantity_shipped')->default(0);
            $table->unsignedInteger('quantity_received')->default(0);
            $table->timestamps();
        });
    }


};
