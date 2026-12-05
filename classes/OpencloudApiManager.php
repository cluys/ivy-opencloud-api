<?php

namespace OpencloudApi;

class OpencloudApiManager
{
    protected array $clients = [];

    public function get(string $id): OpencloudApiClient
    {
        if (! isset($this->clients[$id])) {
            $this->clients[$id] = new OpencloudApiClient(OpencloudApi::find($id));
        }

        return $this->clients[$id];
    }
}
