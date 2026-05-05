<?php

use App\Enums\OrderStatus;
use App\Models\Driver;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Driver::class)->constrained()->cascadeOnDelete();

            $table->string('title');

            $table->dateTime('pickup_date');
            $table->dateTime('dropoff_date');

            $table->string('pickup_address');
            $table->double('pickup_latitude');
            $table->double('pickup_longitude');

            $table->double('dropoff_latitude');
            $table->double('dropoff_longitude');
            $table->string('dropoff_address');

            $table->string('picked_receite')->nullable();
            $table->string('delivered_receite')->nullable();

            $table->enum('status', OrderStatus::cases())->default('new');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
