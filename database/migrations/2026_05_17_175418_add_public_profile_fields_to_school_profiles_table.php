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
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->string('school_name')->nullable()->after('id');
            $table->string('npsn', 100)->nullable()->after('school_name');
            $table->string('headmaster_name')->nullable()->after('phone');
            $table->text('headmaster_message')->nullable()->after('headmaster_name');
            $table->longText('academic_info')->nullable()->after('mission');
            $table->string('school_photo')->nullable()->after('logo');
            $table->longText('maps_embed')->nullable()->after('map_embed_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'school_name',
                'npsn',
                'headmaster_name',
                'headmaster_message',
                'academic_info',
                'school_photo',
                'maps_embed',
            ]);
        });
    }
};
