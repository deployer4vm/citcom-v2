<?php

namespace App\Http\Controllers\Feature;

use App\Base\BaseController;
use App\Facades\Feature;
use App\Http\Controllers\Controller;
use App\Http\Requests\Feature\ConfigRequest;
use App\Models\Feature\Config;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class ConfigController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.feature.active_childs.config')) {
            return abort(404);
        }
    }

    /**
     * Form
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $group
     * 
     * @return \Illuminate\View\View
     */
    public function form(Request $request, string $group): View
    {
        $configs = Feature::listConfig([
            ['group', $group],
            ['show', 1]
        ], 0, 0);
        $data['config'] = [];
        foreach ($configs as $key => $value) {
            $data['config'][$value['group']][$value['key']] = $value->toArray();
        }

        $data['groups'] = Config::select('group')->where('group', '!=', 'system')->groupBy('group')->get();

        return view('apps.features.config.form.form-'.$group, compact('data'), [
            'title' => __('feature.config.name'),
            'breadcrumbs' => [
                __('feature.name') => '',
                __('feature.config.name') => ''
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param \App\Http\Requests\Feature\ConfigRequest $request
     * @param string $group
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ConfigRequest $request, string $group): RedirectResponse
    {
        $update = Feature::updateConfig($group, $request);
        if ($update) {

            Artisan::call('optimize:clear');

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('feature.config.name')
            ]));
        }
        
        return redirect()->back()->with('failed', Feature::error());
    }

    /**
     * Delete File
     * 
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function deleteFile(int $id)
    {
        $delete = Feature::deleteFile($id);

        if ($delete) {
            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => 'File'
            ]));
        } else {
            $this->setError(Feature::error());
        }
        
        return $this->done()->output;
    }
}
