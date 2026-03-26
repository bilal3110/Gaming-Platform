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
        Schema::create('distributors', function (Blueprint $table) {
            $table->id('d_id');
            $table->foreignId('admin_id')->constrained('admin', 'admin_id')->onDelete('cascade');
            $table->string('distributor_name');
            $table->string('distributor_id')->unique();
            $table->string('distributor_password');
            $table->string('distributor_coins')->nullable();
            $table->boolean('distributor_status')->default(1);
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
        Schema::dropIfExists('distributors');
    }
};
