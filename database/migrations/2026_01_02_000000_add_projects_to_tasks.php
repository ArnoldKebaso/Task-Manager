<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        $defaultProject = DB::table('projects')->insertGetId([
            'name' => 'Default',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable()->after('id');
        });

        DB::table('tasks')->whereNull('project_id')->update(['project_id' => $defaultProject]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable(false)->change();
            $table->index(['project_id', 'priority', 'id']);
            $table->foreign('project_id')->references('id')->on('projects');
            $table->dropIndex(['priority', 'id']);
        });
    }

    public function down(): void
    {
        // Flatten project queues into one consecutive list before removing the project IDs.
        DB::transaction(function () {
            $ids = DB::table('tasks')->orderBy('project_id')->orderBy('priority')->orderBy('id')->pluck('id');

            foreach ($ids as $index => $id) {
                DB::table('tasks')->where('id', $id)->update(['priority' => $index + 1]);
            }
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['project_id', 'priority', 'id']);
            $table->dropColumn('project_id');
            $table->index(['priority', 'id']);
        });

        Schema::dropIfExists('projects');
    }
};
