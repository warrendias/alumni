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
        Schema::create('employments', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('employment_status')->nullable();
            $table->enum('employment_status_present', ['Regular','Temporary','Casual','Contractual'])->nullable();

            $table->string('occupation')->nullable();
            $table->integer('business_line')->nullable();
            $table->enum('workplace', ['Local','Abroad'])->nullable();
            $table->integer('position_level')->nullable();
            $table->integer('gross_income')->nullable();
            $table->string('job_source')->nullable();

            $table->string('accept_reasons')->nullable();
            $table->integer('is_job_related_to_course')->nullable();
            $table->integer('is_first_job')->nullable();

            $table->integer('first_employment_status')->nullable();
            $table->string('first_occupation')->nullable();
            $table->integer('first_business_line')->nullable();
            $table->enum('first_workplace', ['Local','Abroad'])->nullable();
            $table->integer('first_position_level')->nullable();
            $table->integer('first_gross_income')->nullable();
            $table->string('first_job_source')->nullable();
            $table->integer('is_first_job_related_to_course')->nullable();

            $table->string('year_duration')->nullable();
            $table->string('job_change')->nullable();
            $table->string('job_duration')->nullable();
            $table->string('year_gap')->nullable();

            $table->string('competencies')->nullable();
            $table->string('reasons_unemployed')->nullable();
            $table->string('reasons_selfemployed')->nullable();

            $table->integer('own_business_line')->nullable();
            $table->integer('own_gross_income')->nullable();
            $table->string('own_year_gap')->nullable();
            $table->string('own_competencies')->nullable();
            $table->text('suggestions')->nullable();

            $table->string('first_job_specify')->nullable();
            $table->string('year_duration_specify')->nullable();
            $table->string('present_job_specify')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employments');
    }
};
