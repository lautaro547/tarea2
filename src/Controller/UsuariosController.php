<?php

namespace App\Controller;

use App\Dominio\Usuario;
use App\Core\View;
use App\Core\Conexion;
use PDOException;
use Exception;



class UsuariosController
{


    public function __construct() {}
    public static function listar()
    {
        // View::render('autos/listar', ['nombre' => $nombre]);

        $usuarios = [];
        try {
            $usuarioObj = new Usuario('', '', '');
            $usuarios = $usuarioObj->listar($usuarioObj);
            View::render('usuarios/listar', ['usuarios' => $usuarios]);
        } catch (Exception $e) {
            View::render('mensaje/comun.php', [
                'titulo' => 'Error al obtener los usuarios',
                'mensaje' => $e->getMessage(),
            ]);
        }
    }
    public function ver($id)
    {
        $pdo = null;
        $stmt = null;
        try {
            
            
    
            //retornar el usuario

            $usuario = Usuario::ver($id);
            View::render('usuarios/ver', ['usuario' => $usuario]);
            
        } catch (PDOException $e) {
            error_log("Error al obtener usuarios: " . $e->getMessage());
            return [];
        } finally {
            $stmt = null;
            $pdo = null;
        }
    }

    private static function arrayToUsuario($row)
    {
        return new Usuario($row['id'], $row['nombre'], $row['email'], $row['rol']);
    }
}
