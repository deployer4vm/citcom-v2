<?php

namespace App\Http\Controllers\Feature;

use App\Base\BaseController;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Illuminate\View\View;
use Illuminate\Support\Str;

class LanguageTextController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.feature.active_childs.language_text')) {
            return abort(404);
        }
    }

    /**
     * Form
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function form(Request $request): View
    {
        $data['languages'] = $this->listLanguage();
        
        $data['files'] = [];
        foreach ($data['languages'] as $key => $value) {
            $data['files'][$key] = Lang::get('language_text', [], $key);
        }

        return view('apps.features.form-language-text', compact('data'), [
            'title' => __('feature.language_text.name'),
            'breadcrumbs' => [
                __('feature.name') => '',
                __('feature.language_text.name') => ''
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param \Illuminate\Http\Request $request
     * @param string $lang
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $lang): RedirectResponse
    {
        $input = $request->all();

        $data = "<?php \n\nreturn [\n";
        foreach ($input['lang'] as $key => $value) {
            $data .= "\t'$key' => [\n";
            foreach ($value as $keyChild => $valueChild) {
                $replaceVal = Str::replace("'", "\'", $valueChild);
                $data .= "\t\t'$keyChild' => '$replaceVal',\n";
            }
            $data .= "\t],\n";
        }
        $data .= "];";

        File::put(base_path('app/MainCms/lang/' . $lang . '/language_text.php'), $data);

        return back()->with('success', __('alert.text.update_success', [
            'attribute' => __('feature.language_text.name')
        ]));
    }
}
