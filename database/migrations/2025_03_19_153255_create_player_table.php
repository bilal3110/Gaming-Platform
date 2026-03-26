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
        Schema::create('player', function (Blueprint $table) {
            $table->id('p_id');
            $table->foreignId('a_id')->constrained('agent','a_id');
            $table->string('player_name');
            $table->string('player_id')->unique();
            $table->string('player_password');
            $table->bigInteger('player_coins')->nullable();
            $table->boolean('player_status')->default(1);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('player');
    }
};
