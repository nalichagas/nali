<?php

use Illuminate\Support\Facades\DB;

//CRUD para lidar com os registros da tabela 

$produto0 = DB::select ("SELECT*FROM produtos WHERE preco > 100");
$produto1 = DB::select0ne("SELECT*FROM produtos WERE id = ? AND nome = ?", [$id,$nome]);
$produto2 = DB:: insert("INSERT INTO produtos (id, nome, preco) VALUES (?,?,?)", [$id, $nome, $preco]);
$produto3 = DB:: uptade("UPTADE");
$produto4 = DB:: delete("DELETE");

//statement para lidar com a tabela 
$geral = DB::statement("ALTER TABLE | CREATE TABLE | DROP TABLE");

?>
