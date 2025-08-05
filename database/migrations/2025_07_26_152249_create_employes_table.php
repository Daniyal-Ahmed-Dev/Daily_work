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
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string("emp_name",50)->notnulll() ->unique();
            $table->string("emp_email",50)->notnulll() ->unique();
            $table->string("emp_contact",50)->notnulll() ->unique();
            $table->string("emp_date_of_birth",50)->notnulll() ;
            $table->text("emp_salary",9)->notnulll() ;
            $table->enum('gender', ['Male', 'Female'])->notnull();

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
        Schema::dropIfExists('employes');
    }
};
