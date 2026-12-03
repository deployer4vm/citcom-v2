<?php

namespace App\Http\Controllers\Feature;

use App\Base\BaseController;
use App\Facades\Feature;
use App\Http\Controllers\Controller;
use App\Notifications\DefaultDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.feature.active_childs.notification')) {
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
            'id',
            'status'
        ]);

        if ($request->input('status') != null) {
            $this->output['params']['filter']['status'] = (string)$request->input('status');
        }

        $this->output['params']['filter'][]['notifiable_type'] = 'App\Models\User';
        $this->output['params']['filter'][]['notifiable_id'] = Auth::user()['id'];

        if ($request->input('id')) {
            Auth::user()->notifications()->where('id', $request->input('id'))->update(['read_at' => now()]);
        }

        $data['notifications'] = Feature::listNotification(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            [
                ['created_at', 'DESC'],
                ['read_at', 'ASC']
            ]
        );
        $data['no'] = $data['notifications']->firstItem();
        $data['notifications']->withQueryString();

        $data['count_unread'] = Auth::user()->unreadNotifications->count();

        return view('apps.features.list-notification', compact('data'), [
            'title' => __('feature.notification.name'),
            'breadcrumbs' => [
                __('feature.name') => 'javascript:;',
                __('feature.notification.name') => '',
            ]
        ]);
    }

    /**
     * Mark As Read
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAsRead(): RedirectResponse
    {
        Auth::user()->unreadNotifications->markAsRead();

        return back();
    }

    /**
     * Read
     * 
     * @param string $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function read(string $id): RedirectResponse
    {
        $notif = Auth::user()->unreadNotifications()->where('id', $id)->first();
        $update = $notif->update(['read_at' => now()]);

        return redirect($notif['data']['link']);
    }
}
