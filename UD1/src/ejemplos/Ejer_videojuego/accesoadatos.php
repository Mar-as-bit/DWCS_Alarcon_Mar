<?php
/**
 * FUnciones de manipulacion de datos en la BD
 */

 define("DSN", "mysql:host=db;dbname=desarrollo");
 define("USER", "usuario");
 define("PASS", "abc1234");
 
 function getConnection():PDO{
    $conexion =new PDO(DSN, USER, PASS);
    return $conexion;
 }

 function addVideojuego(string $nombre, string $plataforma, int $lanzamiento, ?string $genero ):bool{
    $toret = false;
    if(isset($genero)){
    $sql ="INSERT INTO videojuegos(nombre, plataforma, anio_lanzamiento, genero)
            VALUE ('$nombre', '$plataforma', '$lanzamiento', '$genero')";
    }else{
        $sql ="INSERT INTO videojuegos(nombre, plataforma, anio_lanzamiento)
            VALUE ('$nombre', '$plataforma', '$lanzamiento')";
    }try {
        //code...
    } catch (PDOException $th){
        //throw $th;
    }
 }

 function updateVideojuego(int $id, string $nombre, string $plataforma, int $lanzamiento, ?string $genero ):bool{
    $toret = false;

    if(isset($genero)){
        $sql ="UPDATE 'videojuegos'
        SET 'nombre'='$nombre', 'platadorma'='$plataforma', 'anio_lanzamiento'='$lanzamiento','genero'= '$genero')";
        }else{
        $sql ="UPDATE 'videojuegos'
        SET 'nombre'='$nombre', 'platadorma'='$plataforma', 'anio_lanzamiento'='$lanzamiento','genero'= '$genero'= NULL
        WHERE id= '$id'; 
        }try {
            //code...
        } catch (PDOException $th){
            //throw $th;
        }
 }

 function deleteVideojuego(int $id):bool{

 }

 function getVideojuego(int $id):?array{
             $toret = false;
             $sql = "SELECT id, nombre, plataforma, anio_lanzamiento, genero FROM"

 }

 function getAllVideojuego():array{

 }
