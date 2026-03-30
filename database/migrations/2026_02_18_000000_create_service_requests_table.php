<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('short_id', 5)->unique();
            $table->timestamp('sent_at')->nullable();

            $table->string('brand');
            $table->string('type');
            $table->string('model_number');
            $table->string('serial_number')->nullable();
            $table->text('problem_desc');

            $table->string('name');
            $table->text('address');
            $table->string('apartment')->nullable();
            $table->string('city');
            $table->string('postal_code');
            $table->string('phone');
            $table->string('email');

            $table->string('media_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_requests');
    }
};
