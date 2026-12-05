<?php

namespace OpencloudApi;

use Curl\Curl;
use Exception;

class OpencloudApiClient
{
    protected Curl $curl;

    protected string $baseUrl;

    public function __construct(OpencloudApi $opencloudApi)
    {
        $this->baseUrl = $opencloudApi->protocol.'://'.rtrim(
            $opencloudApi->url,
            '/'
        );

        if ($opencloudApi->port) {
            $this->baseUrl .= ':'.$opencloudApi->port;
        }

        $this->curl = new Curl;
        $this->curl->setTimeout(15);
        $this->curl->setConnectTimeout(10);

        if ($opencloudApi->username && $opencloudApi->password) {
            $this->curl->setBasicAuthentication(
                $opencloudApi->username,
                $opencloudApi->password
            );
        }

        $this->curl->setHeader(
            'OCS-APIRequest',
            'true'
        );

        $this->curl->setHeader(
            'Accept',
            'application/json'
        );

        $this->curl->setDefaultJsonDecoder(true);
    }

    /* =========================================================
     * CORE REQUEST
     * ========================================================= */

    protected function request(
        string $method,
        string $endpoint,
        array $data = []
    ): OpencloudApiResponse {

        $url = $this->baseUrl.'/'.ltrim($endpoint, '/');

        switch (strtoupper($method)) {

            case 'GET':
                $this->curl->get($url, $data);
                break;

            case 'POST':
                $this->curl->post($url, $data);
                break;

            case 'PUT':
                $this->curl->put($url, $data);
                break;

            case 'DELETE':
                $this->curl->delete($url, $data);
                break;

            default:
                throw new Exception(
                    'Unsupported HTTP method.'
                );
        }

        if ($this->curl->error) {
            return new OpencloudApiResponse(
                code: $this->curl->getErrorCode(),
                message: $this->curl->getErrorMessage()
            );
        }

        return new OpencloudApiResponse(
            code: $this->curl->getHttpStatusCode(),
            version: $this->curl->response['ocs']['data']['opencloud']['system']['version'] ?? $this->curl->response['version'],
            meta: $this->curl->response['ocs']['meta'] ?? null,
            data: $this->curl->response['ocs']['data'] ?? $this->curl->response
        );
    }

    /* =========================================================
     * HTTP HELPERS
     * ========================================================= */

    public function get(
        string $endpoint,
        array $data = []
    ): OpencloudApiResponse {

        return $this->request(
            'GET',
            $endpoint,
            $data
        );
    }

    public function post(
        string $endpoint,
        array $data = []
    ): OpencloudApiResponse {

        return $this->request(
            'POST',
            $endpoint,
            $data
        );
    }

    public function put(
        string $endpoint,
        array $data = []
    ): OpencloudApiResponse {

        return $this->request(
            'PUT',
            $endpoint,
            $data
        );
    }

    public function delete(
        string $endpoint,
        array $data = []
    ): OpencloudApiResponse {

        return $this->request(
            'DELETE',
            $endpoint,
            $data
        );
    }

    /* =========================================================
     * USERS
     * ========================================================= */

    public function getCurrentUser(): OpencloudApiResponse
    {
        return $this->get(
            '/ocs/v2.php/cloud/user'
        );
    }

    public function getUsers(): OpencloudApiResponse
    {
        return $this->get(
            '/ocs/v2.php/cloud/users'
        );
    }

    public function getUser(
        string $userId
    ): OpencloudApiResponse {

        return $this->get(
            '/ocs/v2.php/cloud/users/'.
            urlencode($userId)
        );
    }

    public function createUser(
        string $userId,
        ?string $email = null,
        ?string $password = null
    ): OpencloudApiResponse {

        return $this->post(
            '/ocs/v2.php/cloud/users',
            [
                'userid' => $userId,
                'email' => $email,
                'password' => $password,
            ]
        );
    }

    /* =========================================================
     * SYSTEM
     * ========================================================= */

    public function getServerInfo(): OpencloudApiResponse
    {
        return $this->get(
            '/ocs/v2.php/apps/serverinfo/api/v1/info'
        );
    }

    public function getCapabilities(): OpencloudApiResponse
    {
        return $this->get(
            '/ocs/v2.php/cloud/capabilities'
        );
    }

    public function getStatus(): OpencloudApiResponse
    {
        return $this->get(
            'status.php'
        );
    }
}
