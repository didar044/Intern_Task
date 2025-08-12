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
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('full_name')->after('id');
            $table->foreignId('user_id')->after('full_name')->constrained()->onDelete('cascade');
            $table->string('email')->after('user_id');
            $table->string('phone')->after('email');
            $table->string('address')->after('phone');
            $table->text('bio')->after('address');
            $table->string('profile_image')->after('bio');
            $table->string('hobbies')->after('profile_image');
            $table->date('date_of_birth')->after('hobbies');
          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            //
        });
    }
};
