<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('formateurs', function (Blueprint $table) {
            if (!Schema::hasColumn('formateurs', 'nom')) {
                $table->string('nom')->nullable();
            }
            if (!Schema::hasColumn('formateurs', 'email')) {
                $table->string('email')->nullable()->unique();
            }
        });

        Schema::table('ateliers', function (Blueprint $table) {
            if (!Schema::hasColumn('ateliers', 'titre')) {
                $table->string('titre')->nullable();
            }
            if (!Schema::hasColumn('ateliers', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('ateliers', 'date')) {
                $table->dateTime('date')->nullable();
            }
            if (!Schema::hasColumn('ateliers', 'duree')) {
                $table->integer('duree')->nullable();
            }
            if (!Schema::hasColumn('ateliers', 'places')) {
                $table->integer('places')->default(0);
            }
            if (!Schema::hasColumn('ateliers', 'formateur_id')) {
                $table->unsignedBigInteger('formateur_id')->nullable();
                $table->foreign('formateur_id')->references('id')->on('formateurs')->nullOnDelete();
            }
        });

        Schema::table('inscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('inscriptions', 'participant_nom')) {
                $table->string('participant_nom')->nullable();
            }
            if (!Schema::hasColumn('inscriptions', 'participant_email')) {
                $table->string('participant_email')->nullable();
            }
            if (!Schema::hasColumn('inscriptions', 'atelier_id')) {
                $table->unsignedBigInteger('atelier_id')->nullable();
                $table->foreign('atelier_id')->references('id')->on('ateliers')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('inscriptions', 'atelier_id')) {
                $table->dropForeign(['atelier_id']);
                $table->dropColumn('atelier_id');
            }
            if (Schema::hasColumn('inscriptions', 'participant_email')) {
                $table->dropColumn('participant_email');
            }
            if (Schema::hasColumn('inscriptions', 'participant_nom')) {
                $table->dropColumn('participant_nom');
            }
        });

        Schema::table('ateliers', function (Blueprint $table) {
            if (Schema::hasColumn('ateliers', 'formateur_id')) {
                $table->dropForeign(['formateur_id']);
                $table->dropColumn('formateur_id');
            }
            if (Schema::hasColumn('ateliers', 'places')) {
                $table->dropColumn('places');
            }
            if (Schema::hasColumn('ateliers', 'duree')) {
                $table->dropColumn('duree');
            }
            if (Schema::hasColumn('ateliers', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('ateliers', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('ateliers', 'titre')) {
                $table->dropColumn('titre');
            }
        });

        Schema::table('formateurs', function (Blueprint $table) {
            if (Schema::hasColumn('formateurs', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('formateurs', 'nom')) {
                $table->dropColumn('nom');
            }
        });
    }
};
