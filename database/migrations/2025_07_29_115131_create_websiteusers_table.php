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
        Schema::create('websiteusers', function (Blueprint $table) {
            $table->id();
            $table->string("Name", 50)->notnulll();
            $table->string("Email", 50)->notnulll()->unique();
            $table->string("Date of Birth", 50)->notnulll();
            $table->string("Contact", 50)-> notnulll() -> unique();
            $table->integer("Password")->notnulll() -> unique();
            $table->enum('gender', ['Male', 'Female'])->notnull();
            $table->text("City", 20)->notnulll();
            $table->text("State", 20)->notnulll();
            $table->integer("Profile")->notnulll();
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
        Schema::dropIfExists('websiteusers');
    }
};
