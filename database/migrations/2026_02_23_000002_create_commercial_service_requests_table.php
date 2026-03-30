<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates `commercial_service_requests` to match the commercial form.
     */
    public function up()
    {
        Schema::create('commercial_service_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Request / Project info
            $table->string('project_phase')->nullable();
            $table->text('address')->nullable();
            $table->string('unit_number')->nullable();
            $table->string('contract_number')->nullable();
            $table->date('request_date')->nullable();

            // Merchant information
            $table->string('merchant_name')->nullable();
            $table->string('merchant_contact')->nullable();
            $table->string('merchant_phone')->nullable();
            $table->string('merchant_email')->nullable();

            // Device information
            $table->text('problem_description')->nullable();
            $table->string('brand')->nullable();
            $table->string('device_type')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();

            // On-site contact for appointment
            $table->string('onsite_contact_name')->nullable();
            $table->string('onsite_contact_phone')->nullable();
            $table->string('onsite_contact_email')->nullable();

            // Uploaded file path(s)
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
        Schema::dropIfExists('commercial_service_requests');
    }
};
