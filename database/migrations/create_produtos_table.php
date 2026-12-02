<?php

use Iluminate\Database\Migrations\Migration;
use Iluminate\Database\Schema\Blueprint;
use Iluminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('produtos', function (Blueprint $table){
            $table->id();
            $table->string('nome', 100)->nullable;
            $table->decimal('preco', 10, 2);
            $table->integer('quantidade')->default(10);
            $table->timestamps();
        });

}
    public function down(): void {
        Schema::dropIfExists('produtos');
    }
};

?>
