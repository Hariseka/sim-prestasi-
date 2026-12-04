
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('lecturer_id')
                ->nullable()
                ->constrained('lecturers')
                ->nullOnDelete();

            $table->string('activity_type', 50);
            $table->string('activity_name', 200);
            $table->string('result', 100)->nullable();
            $table->string('level', 50);
            $table->string('category', 100);

            $table->string('organizer_type', 100)->nullable();
            $table->string('organizer_name', 200)->nullable();

            $table->string('implementation_mode', 30)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->text('info_link')->nullable();
            $table->text('description')->nullable();

            $table->json('details')->nullable();

            $table->string('status', 30)->default('Menunggu');

            $table->timestamps();

            $table->index('activity_type');
            $table->index('level');
            $table->index('status');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
