<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Several children instead of one: every kid has a name, a grade and an avatar,
 * and progress is kept per kid and per track (subject + grade, e.g. "math-1", "english-3").
 * Existing data moves to the first kid, named "דנדן", on the grade 1 math track.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kid_profiles', function (Blueprint $table) {
            $table->string('name', 40)->default('')->after('id');
            $table->unsignedTinyInteger('grade')->default(1)->after('name');
            $table->string('avatar', 16)->default('🦅')->after('grade');
        });

        DB::table('kid_profiles')->update(['name' => 'דנדן', 'grade' => 1]);
        $firstKid = DB::table('kid_profiles')->orderBy('id')->value('id');

        Schema::create('kid_station_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kid_profile_id')->constrained()->cascadeOnDelete();
            $table->string('track', 16);
            $table->unsignedTinyInteger('station');
            $table->unsignedTinyInteger('best_stars')->default(0);
            $table->unsignedInteger('plays')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['kid_profile_id', 'track', 'station']);
        });

        if ($firstKid !== null) {
            foreach (DB::table('station_progress')->get() as $row) {
                DB::table('kid_station_progress')->insert([
                    'kid_profile_id' => $firstKid,
                    'track' => 'math-1',
                    'station' => $row->station,
                    'best_stars' => $row->best_stars,
                    'plays' => $row->plays,
                    'completed_at' => $row->completed_at,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        }

        Schema::dropIfExists('station_progress');

        Schema::table('rounds', function (Blueprint $table) {
            $table->foreignId('kid_profile_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('track', 16)->default('math-1')->after('kid_profile_id');
            $table->index(['kid_profile_id', 'track']);
        });

        if ($firstKid !== null) {
            DB::table('rounds')->update(['kid_profile_id' => $firstKid]);
        } else {
            DB::table('rounds')->delete();
        }

        // Grades 3-4 use numbers well above 255, and English questions have longer labels.
        Schema::table('attempts', function (Blueprint $table) {
            $table->string('type', 16)->default('equation')->change();
            $table->string('skill', 20)->default('add')->change();
            $table->string('label', 120)->nullable()->change();
            $table->integer('a')->nullable()->change();
            $table->integer('b')->nullable()->change();
            $table->integer('answer')->change();
            $table->integer('first_choice')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::create('station_progress', function (Blueprint $table) {
            $table->unsignedTinyInteger('station')->primary();
            $table->unsignedTinyInteger('best_stars')->default(0);
            $table->unsignedInteger('plays')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::table('rounds', function (Blueprint $table) {
            $table->dropForeign(['kid_profile_id']);
            $table->dropIndex(['kid_profile_id', 'track']);
            $table->dropColumn(['kid_profile_id', 'track']);
        });

        Schema::dropIfExists('kid_station_progress');

        Schema::table('kid_profiles', function (Blueprint $table) {
            $table->dropColumn(['name', 'grade', 'avatar']);
        });
    }
};
