<?php

namespace App\Dominio;

use App\Core\Conexion;
use PDOException;

class Usuario implements \JsonSerializable
{
    private int $id;
    private string $nombre;
    private string $email;  
    private string $rol;



    public function __construct(string $nombre, string $email, string $rol, ?int $id = null)
    {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->rol = $rol;
        $this->id = $id ?? 0;
    }


    
    private static function arrayToUsuario(array $row): usuario
    {
        return new Usuario(
            id: $row['id'],
            nombre: $row['nombre'],
            email: $row['email'],
            rol: $row['rol'],

        );
    }


     public static function listar(): array
    {
        $pdo = null;
        $stmt = null;
        try {
            $pdo = Conexion::getPDOConnection();
            $sql = "SELECT id, nombre, email, rol FROM usuarios";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch()) {
                $usuario = self::arrayToUsuario($row);
                $usuarios[] = $usuario;
            }
            //retornar los usuarios
            return $usuarios;
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios: " . $e->getMessage());
            return [];
        } finally {
            $stmt = null;
            $pdo = null;
        }
    }
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'email' => $this->email,
            'rol' => $this->rol,    
        ];
    }

    public static function ver($id)
    {
        $pdo = null;
        $stmt = null;
        try {
            $pdo = Conexion::getPDOConnection();
            $sql = "SELECT id, nombre,email,rol FROM usuarios WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $row = $stmt->fetch();
            $usuario = self::arrayToUsuario($row);
            //retornar el usuario
            return $usuario;
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios: " . $e->getMessage());
            return [];
        } finally {
            $stmt = null;
            $pdo = null;
        }
    }



    public function getId(): int
    {
        return $this->id;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getRol(): string
    {
        return $this->rol;
    }
    
}
