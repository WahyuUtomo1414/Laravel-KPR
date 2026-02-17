<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Traits\BaseModelSoftDeleteDefault;

return new class extends Migration
{
    use BaseModelSoftDeleteDefault;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('thumbnail');
            $table->text('about');
            $table->integer('price');
            $table->integer('bedroom');
            $table->integer('bathroom');
            $table->string('certificate');
            $table->integer('electric');
            $table->integer('land_area');
            $table->integer('building_area');
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('city_id')->constrained('cities');
            $this->base($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
