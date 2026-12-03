<?php

namespace App\Http\Controllers\User;

use App\Base\BaseController;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserLoginFailedController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.user.auth.login_lock.active')) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function list(Request $request): View
    {
        $this->buildParams(true, [
            'user_type'
        ]);

        if ($request->input('user_type') != null) {
            $this->output['params']['filter'][] = ['user_type', $request->input('user_type')];
        }

        $data['faileds'] = User::listLoginFailed(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            [
                ['failed_time', 'DESC']
            ]
        );
        $data['no'] = $data['faileds']->firstItem();
        $data['faileds']->withQueryString();

        return view('apps.users.list-login-failed', compact('data'), [
            'title' => __('user.login_failed.name'),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.login_failed.name') => ''
            ],
        ]);
    }

    /**
     * Reset
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function reset()
    {
        $reset = User::resetLoginFailed();
        if (!$reset) {
            $this->setError(User::error());
        }

        $this->setMessage( __('alert.text.reset_success', [
            'attribute' => __('user.login_failed.name')
        ]));
        
        return $this->done()->output;
    }

    /**
     * Delete
     * 
     * @param string $ip
     * 
     * @return \Illuminate\Http\Response
     */
    public function delete(string $ip)
    {
        $delete = User::deleteLoginFailed([['ip_address', $ip]]);
        if (!$delete) {
            $this->setError(User::error());
        }

        $this->setMessage(__('alert.text.delete_success', [
            'attribute' => __('user.login_failed.name')
        ]));
        
        return $this->done()->output;
    }
}
