<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('undangan_subcategories', function (Blueprint $table) {
            $table->string('slug', 100)->after('name');
        });

        Schema::table('souvenir_subcategories', function (Blueprint $table) {
            $table->string('slug', 100)->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('undangan_subcategories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('souvenir_subcategories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
