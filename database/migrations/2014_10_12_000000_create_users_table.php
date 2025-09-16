<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('student_number')->nullable();
            $table->string('fname');         
            $table->string('mname')->nullable();         
            $table->string('lname');         
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->enum('role', ['Student', 'Coordinator', 'Admin', 'Super Admin'])->nullable();
            $table->string('birthdate')->nullable();
            $table->string('semester')->nullable();
            $table->string('year_graduated')->nullable();
            $table->integer('campus_id')->nullable();
            $table->integer('course_id')->nullable();
            $table->string('specialization')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('civil_status')->nullable();
            $table->enum('status', ['Active','Inactive'])->default('Inactive')->nullable();
            $table->string('Gender')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('residential_address')->nullable();
            $table->string('region')->nullable();
            $table->string('province')->nullable();
            $table->string('location')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        DB::insert('insert into users (id, fname, lname, email, password, role, status, created_at, updated_at) values (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [1, 'Admin', 'User', 'admin@gmail.com', bcrypt('12345678'), 'Admin', 'Active', Carbon::now(), Carbon::now()]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
