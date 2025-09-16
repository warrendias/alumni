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
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        $data = [
            ['name' => 'SITE'],
            ['name' => 'SBA'],
            ['name' => 'STE'],
            ['name' => 'SOC'],
            ['name' => 'SOE'],
            ['name' => 'SOH'],
            ['name' => 'SOHS'],
            ['name' => 'SIHM'],
            ['name' => 'SPS'],
            ['name' => 'SBE']
        ];

        DB::table('campuses')->insert($data);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campuses');
    }
};
