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
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone')->nullable()->after('mobile_number');
            $table->string('reasons_for_taking_course')->after('location')->nullable();
            $table->text('reason_for_taking_course_other')->after('reasons_for_taking_course')->nullable();
            $table->boolean('for_promotion')->nullable()->after('reason_for_taking_course_other');
            $table->boolean('for_development')->nullable()->after('for_promotion');
            $table->text('advance_studies_other')->nullable()->after('for_development');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('telephone');
            $table->dropColumn('reasons_for_taking_course');
            $table->dropColumn('reason_for_taking_course_other');
            $table->dropColumn('for_promotion');
            $table->dropColumn('for_development');
            $table->dropColumn('advance_studies_other');
        });
    }
};
