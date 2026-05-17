<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouriersTable extends Migration
{
    public function up()
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->unsignedTinyInteger('level');
            $table->string('phone', 30);
            $table->string('email', 100)->nullable()->unique();
            $table->string('vehicle_type', 50)->nullable();
            $table->string('plate_number', 20)->nullable();
            $table->text('address')->nullable();
            $table->date('registered_at');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['name']);
            $table->index(['level']);
            $table->index(['registered_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('couriers');
    }
}
