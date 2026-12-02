<?php

use Iluminate\Database\Migrations\Migration;
use Iluminate\Database\Schema\Blueprint;
use Iluminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('produtos', function (Blueprint $table){
            $table->id();
            $table->string('nome', 100);
            $table->decimal('preco', 10, 2);
            $table->integer('quantidade');
        });

}
    public function down(): void {

    }
};

?>
