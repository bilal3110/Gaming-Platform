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
        Schema::create('agent', function (Blueprint $table) {
            $table->id('a_id');
            $table->foreignId('d_id')->constrained('distributors', 'd_id')->onDelete('cascade');
            $table->string('agent_name');
            $table->string('agent_id')->unique();
            $table->string('agent_password');
            $table->bigInteger('agent_coins')->nullable();
            $table->boolean('agent_status')->default(1);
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
        Schema::dropIfExists('agent');
    }
};
