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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->integer('campus_id');
            $table->string('name');
            $table->timestamps();
        });

        $data = [
            ['campus_id' => 1, 'name' => 'Bachelor of Arts in English Language'],
            ['campus_id' => 1, 'name' => 'Bachelor of Arts in Economics'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Biology'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Nutrition and Dietetics'],
            ['campus_id' => 1, 'name' => 'Bachelor of Public Administration'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Business Administration'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Computer Science'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science in Mathematics'],
            ['campus_id' => 1, 'name' => 'Bachelor of Science Hospitality Management '],
            ['campus_id' => 1, 'name' => 'Bachelor of Secondary Education'],
            ['campus_id' => 1, 'name' => 'Bachelor of Technical-Vocational Teacher Education'],
            ['campus_id' => 1, 'name' => 'Bachelor of Technology and Livelihood Education'],
            ['campus_id' => 1, 'name' => 'BACHELOR OF SCIENCE IN COMPUTER SCIENCEechnology'],

            ['campus_id' => 2, 'name' => 'Bachelor of Science in Hospitality Management '],
            ['campus_id' => 2, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 2, 'name' => 'Bachelor of Science in Business Administration'],
            ['campus_id' => 2, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 2, 'name' => 'Bachelor of Secondary Education'],

            ['campus_id' => 3, 'name' => 'Bachelor of Secondary Education'],
            ['campus_id' => 3, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 3, 'name' => 'Bachelor of Technology and Livelihood Education'],
            ['campus_id' => 3, 'name' => 'Bachelor of Industrial Technology '],
            ['campus_id' => 3, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 3, 'name' => 'Bachelor of Science in Business Administration'],

            ['campus_id' => 4, 'name' => 'Bachelor of Secondary Education'],
            ['campus_id' => 4, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 4, 'name' => 'Bachelor of Early Childhood Education'],
            ['campus_id' => 4, 'name' => 'Bachelor of Physical Education'],
            ['campus_id' => 4, 'name' => 'Bachelor of Technology Livelihood Education'],
            ['campus_id' => 4, 'name' => 'Bachelor of Arts in English Language'],
            ['campus_id' => 4, 'name' => 'Bachelor of Public Administration'],
            ['campus_id' => 4, 'name' => 'Bachelor of Science Business Administration'],
            ['campus_id' => 4, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 4, 'name' => 'Bachelor of Science in Nursing'],
            
            ['campus_id' => 5, 'name' => 'Bachelor of Science in Criminology '],
            ['campus_id' => 5, 'name' => 'Bachelor of Science in Fisheries'],
            ['campus_id' => 5, 'name' => 'Bachelor of Science in Environmental Science'],
            ['campus_id' => 5, 'name' => 'Bachelor of Secondary Education Major in Science'],

            ['campus_id' => 6, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 6, 'name' => 'Bachelor of Secondary Education Major in Social Studies'],
            ['campus_id' => 6, 'name' => 'Bachelor of Science in Agriculture'],

            ['campus_id' => 7, 'name' => 'Bachelor in Business Administration Major in Marketing Management'],
            ['campus_id' => 7, 'name' => 'Bachelor in Business Administration Major in Financial Management '],
            ['campus_id' => 7, 'name' => 'Bachelor in Hospitality Management'],
            ['campus_id' => 7, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 7, 'name' => 'Bachelor of Science in Office Administration '],
            ['campus_id' => 7, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 7, 'name' => 'Bachelor of Secondary Education Major in Filipino'],
            ['campus_id' => 7, 'name' => 'Bachelor of Secondary Education Major in Social Science'],
            ['campus_id' => 7, 'name' => 'Bachelor of Technology and Livelihood Education'],

            ['campus_id' => 8, 'name' => 'Bachelor of Science in Agriculture'],
            ['campus_id' => 8, 'name' => 'Bachelor of Science in Agribusiness Management'],
            ['campus_id' => 8, 'name' => 'Bachelor of Science in Agricultural and Biosystem Engineering '],
            ['campus_id' => 8, 'name' => 'Bachelor of Elementary Education'],
            ['campus_id' => 8, 'name' => 'Bachelor of Secondary Education Major in Math'],
            ['campus_id' => 8, 'name' => 'Bachelor of Secondary Education Major in English'],
            ['campus_id' => 8, 'name' => 'Bachelor of Technology and Livelihood Education'],

            ['campus_id' => 9, 'name' => 'Bachelor of Secondary Education'],
            ['campus_id' => 9, 'name' => 'Bachelor of Arts in English Language '],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Early Childhood Education'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Information Technology'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Mathematics'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Architecture'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Civil Engineering'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Computer Engineering'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Electrical Engineering'],
            ['campus_id' => 9, 'name' => 'Bachelor of Science in Mechanical Engineering']
        ];

        DB::table('courses')->insert($data);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
