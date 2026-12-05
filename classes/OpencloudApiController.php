<?php

namespace OpencloudApi;

use Ivy\Shared\Base\Controller;
use Ivy\Shared\Core\Path;
use Ivy\Template\Presentation\View\View;
use Ivy\User\Domain\Exception\AuthorizationException;

class OpencloudApiController extends Controller
{
    protected OpencloudApi $opencloudApi;

    protected OpencloudApiManager $opencloudApiManager;

    protected OpencloudApiForm $opencloudApiForm;

    public function __construct()
    {
        parent::__construct();
        $this->opencloudApi = new OpencloudApi;
        $this->opencloudApiManager = new OpencloudApiManager;
        $this->opencloudApiForm = new OpencloudApiForm;
    }

    /**
     * @throws AuthorizationException
     */
    public function add(): void
    {
        $this->opencloudApi->authorize('add');

        $data = $this->request->request->all();
        $result = $this->opencloudApiForm->validate($data);

        if (! $result->valid) {
            $this->flashBag->set('errors', $result->errors);
            $this->flashBag->set('old', $result->old);
        } else {
            $opencloudApi = new OpencloudApi;
            $opencloudApi->fill($result->data)->save();
            $this->flashBag->add('success', 'Opencloud API connection '.$opencloudApi->url.' added successfully.');
        }

        $this->redirect('/admin/plugin/opencloudapi/index');
    }

    /**
     * @throws AuthorizationException
     */
    public function update(): void
    {
        $this->opencloudApi->authorize('update');

        $data = $this->request->request->all();
        if (! $data['credentials']) {
            unset($data['username']);
            unset($data['password']);
        }
        $result = $this->opencloudApiForm->validate($data);

        if (! $result->valid) {
            $this->flashBag->set('errors', $result->errors);
            $this->flashBag->set('old', $result->old);
        } else {
            $opencloudApi = OpencloudApi::find($data['id']);
            $opencloudApi->fill($result->data)->save();
            $this->flashBag->add('success', 'Opencloud API connection '.$opencloudApi->url.' updated successfully.');
        }

        $this->redirect('/admin/plugin/opencloudapi/index');
    }

    /**
     * @throws AuthorizationException
     */
    public function delete(): void
    {
        $opencloudApi = OpencloudApi::find($this->request->request->get('delete'));

        if ($opencloudApi) {
            $opencloudApi->authorize('delete');

            $opencloudApi->delete();
            $this->flashBag->add(
                'success',
                'Opencloud API connection '.$opencloudApi->url.' deleted successfully.'
            );
        }

        $this->redirect('/admin/plugin/opencloudapi/index');
    }

    /**
     * @throws AuthorizationException
     */
    public function index(): void
    {
        $this->opencloudApi->authorize('index');

        $opencloudApis = OpencloudApi::all();

        View::render(Path::get('PLUGINS_PATH').'opencloudapi/template/index.latte', [
            'opencloudApis' => $opencloudApis,
        ]);
    }

    public function response(): void
    {
        $opencloudApis = OpencloudApi::all();

        foreach ($opencloudApis as $opencloudApi) {
            try {
                $opencloudApiClient = $this->opencloudApiManager->get($opencloudApi->id);
                $opencloudApi->response = $opencloudApiClient->getStatus();
                if (isset($opencloudApi->response->data['installed'])) {
                    $opencloudApi->response = $opencloudApiClient->getServerInfo();
                }
            } catch (\Throwable $e) {
                $opencloudApi->status = (object) [
                    'code' => 'TIMEOUT',
                    'message' => $e->getMessage(),
                ];
            }
        }

        View::render(Path::get('PLUGINS_PATH').'opencloudapi/template/response.latte', [
            'opencloudApis' => $opencloudApis,
        ]);
    }
}
