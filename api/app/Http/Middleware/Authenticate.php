<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

class Authenticate
{
    /**
     * Handle an incoming request.
     *
     * Valida o token com JWTAuth e injeta um usuário em memória para evitar
     * que o provider Eloquent execute retrieveById (consulta ao BD).
     */
    public function handle($request, Closure $next, $guard = null)
    {
        $secret = env('JWT_SECRET');
        if (! isset($secret) || empty($secret)) {
            return response()->json([
                'status' => false,
                'message' => 'Chave secreta JWT não configurada',
                'dados' => []
            ], 500);
        }
        
        try {
            // Apenas parse/valida token — isto NÃO deve acionar provider/DB
            $payload = JWTAuth::parseToken()->getPayload();
        } catch (TokenExpiredException $e) {
            return response()->json(['status' => false, 'message' => 'Token expirado', 'dados' => []], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['status' => false, 'message' => 'Token inválido', 'dados' => []], 401);
        } catch (JWTException $e) {
            return response()->json(['status' => false, 'message' => 'Token ausente ou mal formado', 'dados' => []], 401);
        }

        // extrai claims disponíveis (payload é um Tymon\JWTAuth\Payload)
        $claims = $payload->toArray();
        $id    = $payload->get('sub') ?? $claims['sub'] ?? null;
        $nome  = $payload->get('nome') ?? $claims['nome'] ?? null;
        $email = $payload->get('email') ?? $claims['email'] ?? null;

        // cria usuário em memória com os atributos disponíveis no token
        $userAttributes = [
            'id'    => $id,
            'nome'  => $nome,
            'email' => $email,
            // adicione outros claims se desejar
        ];

        $user = new GenericUser($userAttributes);

        // registra o usuário no container auth (Auth::user())
        if (app()->bound('auth')) {
            app('auth')->setUser($user);
        }

        // registra o usuário também no guard específico para evitar retrieveById
        try {
            if ($guard) {
                Auth::guard($guard)->setUser($user);
            } else {
                // registra no guard default
                Auth::setUser($user);
            }
        } catch (\Throwable $e) {
            // se não conseguir setar no guard, ignoramos porque app('auth')->setUser já fornece auth()->user()
        }

        // garante que $request->user() retorne o usuário em memória
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        // opcional: disponibiliza payload completo para uso posterior
        $request->attributes->set('jwt_payload', $claims);

        return $next($request);
    }
}