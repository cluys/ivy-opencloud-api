<?php

namespace OpencloudApi;

use Ivy\Shared\Base\Form;
use Ivy\Shared\Presentation\Rule\UniqueRule;

class OpencloudApiForm extends Form
{
    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'protocol' => ['required', 'not_nullable', 'string'],
            'url' => ['required', 'string', new UniqueRule([OpencloudApi::class])],
            'port' => ['numeric', 'nullable'],
            'username' => ['string', 'nullable'],
            'password' => ['string', 'nullable'],
        ];
    }
}
