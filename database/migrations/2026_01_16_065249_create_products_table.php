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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->index();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade');
            $table->decimal('price', 8, 2);
            $table->boolean('in_stock')->defaultValue(false);
            $table->double('rating', 1, 3)->min(0)->max(5)->nullable()->defaultValue(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        DB::table('products')->insert([
            [
                'name'      => 'Товар №1',
                'category_id' => 1,
                'price'     => 100.28,
                'in_stock'  => true,
                'rating'    => 4.8,
            ],
            [
                'name'      => 'Товар 2',
                'category_id' => 1,
                'price'     => 200,
                'in_stock'  => false,
                'rating'    => 3.2,
            ],
            [
                'name'      => 'Третий товар',
                'category_id' => 1,
                'price'     => 250,
                'in_stock'  => true,
                'rating'    => 3.9,
            ],
            [
                'name'      => 'Подарок',
                'category_id' => 1,
                'price'     => 320,
                'in_stock'  => true,
                'rating'    => 3,
            ],
            [
                'name'      => 'Санки',
                'category_id' => 2,
                'price'     => 299,
                'in_stock'  => true,
                'rating'    => 4.4,
            ],
            [
                'name'      => 'Лопата',
                'category_id' => 2,
                'price'     => 1499,
                'in_stock'  => false,
                'rating'    => 5,
            ],
            [
                'name'      => 'Расческа',
                'category_id' => 2,
                'price'     => 78,
                'in_stock'  => true,
                'rating'    => 2,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
