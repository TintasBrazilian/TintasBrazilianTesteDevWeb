<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\DatabaseMySql;
use App\Exceptions\RecursoNaoEncontradoException;

class UserApi extends Model implements AuthenticatableContract, JWTSubject
{
    use Authenticatable; 

    protected $table = 'usuarios_api'; 
    protected $fillable = ['nome', 'email', 'password'];

    protected $hidden = ['password'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public static function queryValidacaoUsuarioAPI($email, $senha) {

        $db = new DatabaseMySql();

        $query = "SELECT
                id,
                nome,
                email,
                created_at,
                updated_at,
                password
            FROM
                usuarios_api
            WHERE
                email = '".$email."'
        ";

        $usuario = $db->selectOne($query);

        if(empty($usuario)) {
            throw new RecursoNaoEncontradoException('Usuario não encontrado');
        }

        if (!password_verify($senha, $usuario['password'])) {
            return null;
        }

        return $usuario;
    }

    public function queryUsuarioPorId($id) {

        $db = new DatabaseMySql();

        $query = "SELECT
                id,
                nome,
                email,
                created_at,
                updated_at
            FROM
                usuarios_api
            WHERE
                id = ?    
        ";

        $usuario = $db->selectOne($query, [$id]);

        return $usuario;
    }
}
