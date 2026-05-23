<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->integer('age') ;
            $table->string('email') ;
            $table->string('phone') ;
            $table->string('adresse');
            $table->timestamps();

            $table->index('id');

        });
    }


    
    
};
