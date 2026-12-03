<?php

namespace App\Http\Controllers\User;

use App\Base\BaseController;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserLogController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.user.active_childs.log')) {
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
        $this->buildParams();
        $this->mergeParams([
            'filter' => [
                'with' => ['user']
            ]
        ]);

        if (!Auth::user()->hasRole('webdev|super')) {
            $this->output['params']['filter'][] = ['user_id', Auth::user()['id']];
        }

        $data['logs'] = User::listUserLog(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            [
                ['created_at', 'DESC']
            ]
        );
        $data['no'] = $data['logs']->firstItem();
        $data['logs']->withQueryString();

        return view('apps.users.list-log', compact('data'), [
            'title' => __('user.log.name'),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.log.name') => ''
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
        $reset = User::resetLog();
        if (!$reset) {
            $this->setError(User::error());
        }

        $this->setMessage( __('alert.text.reset_success', [
            'attribute' => __('user.log.name')
        ]));
        
        return $this->done()->output;
    }

    /**
     * Delete
     * 
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function delete(int $id)
    {
        $delete = User::deleteUserLog($id);
        if (!$delete) {
            $this->setError(User::error());
        }

        $this->setMessage(__('alert.text.delete_success', [
            'attribute' => __('user.log.name')
        ]));
        
        return $this->done()->output;
    }
}
