<?php


    function get_curl_api_web(string $rota, array $array_parametros, string $api)
    {
        $token = getToken($api);
        $curl = curl_init();

        $url = getenv($api).$rota;
        $query_string = http_build_query($array_parametros);
        $url .= '?' . $query_string;

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_USERPWD, getenv('API_USER').":".getenv('API_PASS'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'User-Agent: SistemaWeb-User',
            'Authorization: Bearer ' . $token
        ));

        $response = json_decode(curl_exec($curl), true);

        curl_close($curl);

        return $response;
    }

    function post_curl_api_web(string $rota, array $data_to_post, string $api)
    {
        $token = getToken($api);
        $curl = curl_init();
        $url = getenv($api).$rota;

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data_to_post));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'User-Agent: SistemaWeb-User',
            'Authorization: Bearer ' . $token
        ));

        $result = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($result, true);

        return $result;
    }

    function delete_curl_api_web(string $rota, array $data_to_send, string $api)
    {
        $token = getToken($api);
        $curl = curl_init();
        $url = getenv($api) . $rota;

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data_to_send));
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'User-Agent: SistemaWeb-User',
            'Authorization: Bearer ' . $token
        ));

        $result = curl_exec($curl);
        curl_close($curl);

        return json_decode($result, true);
    }

    function put_curl_api_web(string $rota, array $data_to_put, string $api)
    {
        $token = getToken($api);
        $curl = curl_init();

        $url = getenv($api) . $rota;

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30); // Tempo máximo de conexão
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC); // Método de autenticação
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); // Retorna a resposta como string
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT'); // Altera para método PUT
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data_to_put)); // Envia os dados no corpo da requisição
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // Desabilita a verificação SSL (para uso em ambientes de desenvolvimento/teste)
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'User-Agent: SistemaWeb-User',
            'Authorization: Bearer ' . $token // Descomente se precisar de autenticação com token
        ));

        $result = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($result, true);

        return $result;
    }

    function getToken(string $api) {
        $curl = curl_init();
        $url = getenv($api).'v1/login';
        
        $data = [
            'email' => getenv($api.'_LOGIN'),
            'password' => getenv($api.'_PASS'),
        ];

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Content-Type: multipart/form-data'
        ));

        $result = curl_exec($curl);

        curl_close($curl);

        $json_result = $result;

        if ($result !== false)
        {
            $response = json_decode($result, true);

            $json_result = $response['RESULT'][0];
        }

        return $response['token'];
    }