<?php

namespace Cluys\Plugin\OpencloudApi;

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;
use Ivy\Plugin\Application\Contracts\PluginInterface;
use Ivy\Shared\Presentation\Routing\Route;
use Ivy\User\Application\Service\AuthService;

class OpencloudApiPlugin implements PluginInterface
{
    public function register(AuthService $auth): void
    {
        Route::mount('/admin/plugin/opencloudapi', function () {
            Route::get('/index', '\OpencloudApi\OpencloudApiController@index')
                ->before('\Ivy\User\Presentation\Controller\AdminController@before');
            Route::get('/response', '\OpencloudApi\OpencloudApiController@response')
                ->before('\Ivy\User\Presentation\Controller\AdminController@before');
            Route::post('/add', '\OpencloudApi\OpencloudApiController@add')
                ->before('\Ivy\User\Presentation\Controller\AdminController@before');
            Route::post('/delete', '\OpencloudApi\OpencloudApiController@delete')
                ->before('\Ivy\User\Presentation\Controller\AdminController@before');
            Route::post('/update', '\OpencloudApi\OpencloudApiController@update')
                ->before('\Ivy\User\Presentation\Controller\AdminController@before');
        });
    }

    public function install(): void
    {
        Capsule::schema()->create('opencloud_apis', function (Blueprint $table) {
            $table->increments('id');
            $table->string('protocol', 50);
            $table->string('url', 255);
            $table->integer('port')->nullable();
            $table->string('username', 255)->nullable();
            $table->string('password', 255)->nullable();
            $table->timestamps();
        });
    }

    public function uninstall(): void
    {
        Capsule::schema()->dropIfExists('opencloud_apis');
    }
}
