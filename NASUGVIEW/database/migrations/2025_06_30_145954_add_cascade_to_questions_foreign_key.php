<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    // Check current FK on questions.form_id
    $row = collect(DB::select("
      SELECT rc.CONSTRAINT_NAME, rc.DELETE_RULE
      FROM information_schema.REFERENTIAL_CONSTRAINTS rc
      WHERE rc.CONSTRAINT_SCHEMA = DATABASE()
        AND rc.TABLE_NAME = 'questions'
        AND rc.REFERENCED_TABLE_NAME = 'forms'
    "))->first();

    // If there is no FK yet, add one with CASCADE.
    if (!$row) {
      // Ensure column exists before adding FK (defensive)
      if (Schema::hasColumn('questions', 'form_id')) {
        DB::statement("
          ALTER TABLE `questions`
          ADD CONSTRAINT `questions_form_id_foreign`
          FOREIGN KEY (`form_id`) REFERENCES `forms`(`form_id`) ON DELETE CASCADE
        ");
      }
      return;
    }

    // If FK exists but already CASCADE, do nothing.
    if (strtoupper($row->DELETE_RULE ?? '') === 'CASCADE') {
      return;
    }

    // Otherwise, drop the existing FK by its actual name, then add CASCADE.
    $constraint = $row->CONSTRAINT_NAME;
    DB::statement("ALTER TABLE `questions` DROP FOREIGN KEY `{$constraint}`");
    DB::statement("
      ALTER TABLE `questions`
      ADD CONSTRAINT `questions_form_id_foreign`
      FOREIGN KEY (`form_id`) REFERENCES `forms`(`form_id`) ON DELETE CASCADE
    ");
  }

  public function down(): void
  {
    // Reverse: ensure the FK exists but without CASCADE (NO ACTION).
    $row = collect(DB::select("
      SELECT rc.CONSTRAINT_NAME, rc.DELETE_RULE
      FROM information_schema.REFERENTIAL_CONSTRAINTS rc
      WHERE rc.CONSTRAINT_SCHEMA = DATABASE()
        AND rc.TABLE_NAME = 'questions'
        AND rc.REFERENCED_TABLE_NAME = 'forms'
    "))->first();

    if ($row) {
      DB::statement("ALTER TABLE `questions` DROP FOREIGN KEY `{$row->CONSTRAINT_NAME}`");
    }

    // Re-add FK without cascade (default NO ACTION)
    if (Schema::hasColumn('questions', 'form_id')) {
      DB::statement("
        ALTER TABLE `questions`
        ADD CONSTRAINT `questions_form_id_foreign`
        FOREIGN KEY (`form_id`) REFERENCES `forms`(`form_id`)
      ");
    }
  }
};
