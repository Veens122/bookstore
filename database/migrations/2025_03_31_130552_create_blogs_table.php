<?php

use App\Models\category;
use App\Models\User;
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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();

            // How to create a foreign key

            $table->foreignIdFor(User::class)->index()->constrained()->onDelete('cascade');
            $table->foreignIdFor(category::class)->index()->constrained()->onDelete('cascade'); //the cascade can be set to null if you don't want to delete the profile
            $table->string('title');
            $table->text('content');
            $table->string('image')->nullable();
            $table->enum('status', ['published', 'unpublished'])->default('unpublished');
            //After filling in all these, then migrate



            // another way to create a foreign key
            // $table->unsignedBigInteger('author_id');
            // $table->unsignedBigInteger('category_id');

            // define the foreign contraints
            // $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('category_id')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
