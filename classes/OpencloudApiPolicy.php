<?php

namespace OpencloudApi;

use Ivy\Shared\Base\Policy;

class OpencloudApiPolicy extends Policy
{
    public function add(OpencloudApi $opencloudApi): bool
    {
        return $this->canEditAsAdmin();
    }

    public function update(OpencloudApi $opencloudApi): bool
    {
        return $this->canEditAsAdmin();
    }

    public function delete(OpencloudApi $opencloudApi): bool
    {
        return $this->canEditAsAdmin();
    }

    public function index(OpencloudApi $opencloudApi): bool
    {
        return $this->canEditAsEditor();
    }

    public function status(OpencloudApi $opencloudApi): bool
    {
        return $this->canEditAsEditor();
    }
}
