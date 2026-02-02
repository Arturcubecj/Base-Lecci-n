<?php 
class Conexion{
    public static function conectar(){
        $servidor = "localhost";
        $usuario = "root";
        $contra = "";
        $base_datos = "sistema_usuario_db";
        try{
            $pdo = new PDO("mysql:host=$servidor;dbname=$base_datos;charset=utf8", $usuario, $contra);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }catch(PDOException $e){
            die("Error de conexion: " . $e->getMessage());
        }
    }
}
?>