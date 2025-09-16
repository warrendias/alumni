<?php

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
        Schema::create('specializations', function (Blueprint $table) {
            $table->id();
            $table->integer('course_id');
            $table->string('name');
            $table->timestamps();
        });

        $data = [
            ['course_id' => 6,  'name' => 'Major in Financial Management'],
            ['course_id' => 6,  'name' => 'Major in Operations Management'],
            ['course_id' => 9,  'name' => 'Major in Pure Mathematics'],
            ['course_id' => 9,  'name' => 'Major in Statistics'],
            ['course_id' => 9,  'name' => 'Major in CIT'],
            ['course_id' => 14, 'name' => 'Major in Automotive Technology'],
            ['course_id' => 14, 'name' => 'Major in Ceramics Technology'],
            ['course_id' => 14, 'name' => 'Major in Civil Technology'],
            ['course_id' => 14, 'name' => 'Major in Drafting Technology'],
            ['course_id' => 14, 'name' => 'Major in Electrical Technology'],
            ['course_id' => 14, 'name' => 'Major in Electronics Technology'],
            ['course_id' => 14, 'name' => 'Major in Food Service Management'],
            ['course_id' => 14, 'name' => 'Major in Garments, Fashion and Design'],
            ['course_id' => 14, 'name' => 'Major in Mechanical Technology'],
            ['course_id' => 26, 'name' => 'Majors in (Science, Math, Social Studies, Communication Arts - English, Filipino)'],
            ['course_id' => 27, 'name' => 'Major in (General Education)'],
            ['course_id' => 33, 'name' => 'Major in (Marketing Management)'],
            ['course_id' => 59, 'name' => 'Major in Filipino'],
            ['course_id' => 59, 'name' => 'Major in Science'],
            ['course_id' => 62, 'name' => 'Major in Web and Mobile Development'],
            ['course_id' => 62, 'name' => 'Major in Data Analytics'],
            ['course_id' => 63, 'name' => 'Major in Pure Mathematics'],
            ['course_id' => 63, 'name' => 'Major in Statistics'],
            ['course_id' => 63, 'name' => 'Major in Computer Information Technology']
        ];

        DB::table('specializations')->insert($data);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('specializations');
    }
};
