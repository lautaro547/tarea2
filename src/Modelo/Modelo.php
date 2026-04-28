<?php

namespace App\Dominio;

use App\Core\Conexion;
use PDO;

use PDOException;

class Usuario
{
    public function obtenerPorId($id)
    {
        $db = Conexion::getPDOConnection();
        $query = "SELECT id, rol, nombre, email FROM usuarios WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    public function listar($id){
        $pdo = null;
        $stmt = null;
        try {
            $usuarios = [];
            $pdo = Conexion::getPDOConnection();
            $sql = "SELECT id, nombre,email,rol, version FROM usuarios";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch()) {
                $usuario = self::arrayToUsuario($row);
                $usuarios[] = $usuario;
            }
            //retornar los autos
            return $usuarios;
        } catch (PDOException $e) {
            print_r($e);
            return [];
        } finally {
            $stmt = null;
            $pdo = null;
        }

    }


    private static function arrayToUsuario(array $row): Usuario
    {
        return new Usuario(
            rol: $row['rol'],
            email: $row['email'],
            nombre: $row['nombre'],
            id: $row['id']
        );
    }

      
        
    
}
