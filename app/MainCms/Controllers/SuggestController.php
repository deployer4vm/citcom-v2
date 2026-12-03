<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;

use App\Facades\User\User;
use App\MainCms\Models\Suggest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SuggestController extends BaseController
{

    public function list(Request $request)
    {
        $data['suggests'] = Suggest::with('user', 'member')->orderBy('created_at', 'desc')->paginate(10);
        $data['no'] = $data['suggests']->firstItem();
        $data['suggests']->withQueryString();

        return view('apps.suggest.list', compact('data'), [
            'title' => __('suggest.name'),
            'breadcrumbs' => [
                __('suggest.name') => ''
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $data['suggests'] = Suggest::where('user_id', Auth::user()['id'])->orderBy('created_at', 'desc')->paginate(10);
        $data['no'] = $data['suggests']->firstItem();

        return view('apps.suggest.form', compact('data'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'suggest' => 'required',
        ]);

        $input = $request->all();
        $input['created_at'] = now();
        $input['updated_at'] = $input['created_at'];
        $data = Suggest::create($input);

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['user_id'],
                'section' => 'suggest',
                'subsection' => '',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success',
                ],
                'content' => $data,
            ]);

            return redirect()->back()->with('success', __('alert.text.create_success', [
                'attribute' => __('suggest.name'),
            ]));
        }

        return redirect()->back()->with('failed', Suggest::error());
    }
}