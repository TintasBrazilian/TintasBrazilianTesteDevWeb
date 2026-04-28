<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Hash;
use App\Models\UserApi;
use App\Service\UserApiService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (!isset($credentials['email']) || !isset($credentials['password'])) {
            return response()->json([
                'status' => false,
                'message' => 'Email e senha são obrigatórios',
                'dados' => null
            ], 422);
        }

        $userArray = UserApi::queryValidacaoUsuarioAPI($credentials['email'], $credentials['password']);

        if (empty($userArray)) {
            return response()->json([
                'status' => false,
                'message' => 'Credenciais inválidas',
                'dados' => null
            ], 401);
        }

        try {
            // cria um model Eloquent a partir do array (exists = true)
            $user = UserApi::hydrate([$userArray])->first();

            // GERA O TOKEN COM CLAIMS (nome/email)
            $token = JWTAuth::claims([
                'nome'  => $user->nome,
                'email' => $user->email,
            ])->fromUser($user);

        } catch (JWTException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Não foi possível criar o token',
                'dados' => null
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Validação bem sucedida.',
            'token' => $token,
            'dados' => [
                'id'    => $user->id,
                'nome'  => $user->nome,
                'email' => $user->email
            ]
        ], 200);
    }

    // Se não quiser bater no DB aqui, retorne o payload (não use authenticate())
    public function usuario(Request $request)
    {
        try {
            // retorna claims do token sem consultar o DB
            $payload = JWTAuth::parseToken()->getPayload()->toArray();
            return response()->json(['status' => true, 'dados' => $payload], 200);
        } catch (JWTException $e) {
            return response()->json(['status' => false, 'message' => 'Token inválido ou ausente', 'dados' => null], 401);
        }
    }

    public function logout()
    {
        try {
            $token = JWTAuth::getToken();
            if ($token) {
                JWTAuth::invalidate($token);
            }
        } catch (JWTException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erro ao invalidar token: ' . $e->getMessage(),
                'dados' => null
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Logout realizado com sucesso',
            'dados' => null
        ], 200);
    }

    public function usuarioId($id)
    {
        if (! $id) {
            return response()->json([
                'status' => false,
                'message' => 'Não foi encontrado valor válido como parâmetro',
                'dados' => null,
                'erros' => [
                    'Envio de ID como parâmetro é obrigatório',
                ]
            ], 422);
        }

        $UserApiService = new UserApiService();
        return $UserApiService->recuperarUsuarioPorId($id);
    }
}