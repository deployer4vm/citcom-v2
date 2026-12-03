<?php

namespace App\Http\Controllers\User;

use App\Base\BaseController;
use App\Facades\User\User;
use App\Facades\User\UserAcl;
use App\Facades\User\UserAuth;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ChangeAvatarRequest;
use App\Http\Requests\User\ProfileRequest;
use App\Http\Requests\User\UserRequest;
use App\Mail\User\EmailVerification;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class UserController extends BaseController
{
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
            'role_id',
            'role_not',
            'role_level',
            'active'
        ]);

        if (Auth::user()->hasRole('support'))
            $this->output['params']['filter']['role_not'] = ['webdev', 'super'];

        if (isset(Auth::user()['roles'][0]) && Auth::user()['roles'][0]['level'] >= 4)
            $this->output['params']['filter']['role_level'] = Auth::user()['roles'][0]['level'];

        if ($request->input('active') != null) {
            $this->output['params']['filter']['active'] = (string)$request->input('active');
        }

        if ($request->input('role_id', '')) {
            $this->output['params']['filter']['role_id'] = $request->input('role_id');
        }

        $data['users'] = User::listUser(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['users']->firstItem();
        $data['users']->withQueryString();

        $data['roles'] = UserAcl::listRole([
            ['level', '>=', Auth::user()->roles[0]['level']]
        ], 0, 0);

        return view('apps.users.list', compact('data'), [
            'title' => __('user.name'),
            'breadcrumbs' => [
                __('user.menu.user_management') => 'javascript:;',
                __('user.name') => '',
            ]
        ]);
    }

    /**
     * Detail
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function detail(Request $request, int $id): View
    {
        $data['user'] = User::getUser($id);
        $data['logs'] = User::listUserLog(
            [
                ['user_id', $id]
            ],
            5,
            false,
            [
                ['created_at', 'DESC']
            ]
        );
        $this->userAllowed($data['user']);
        
        return view('apps.users.detail', compact('data'), [
            'title' => __('user.name').' - '.__('global.button.detail'),
            'routeBack' => route('user.list'),
            'breadcrumbs' => [
                __('user.menu.user_management') => 'javascript:;',
                __('user.name') => route('user.list'),
                __('global.button.detail') => '',
            ]
        ]);
    }

    /**
     * bypass
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bypass(Request $request, int $id): RedirectResponse
    {
        $user = User::getUser($id);
        $this->userAllowed($user);
        if ($id == Auth::user()['id'])
            return abort(403);

        if (!$user['active'])
            return back()->with('warning', __('user.alert.inactive'));

        $auth = Auth::loginUsingId($id);
        if ($auth) {

            UserAuth::setSession($user['session']);

            $redirect = redirect()->route('dashboard');
            if (!$user->hasRole(config('cmsConfig.module.user.auth.role_backend')))
                $redirect = redirect()->route('home');

            return $redirect->with('success', __('auth.login.alert.success'));
        }
        
        return redirect()->back()->with('failed', 'Bypass failed');
    }

    /**
     * Create
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function create(Request $request): View
    {
        $data['roles'] = UserAcl::listRole([
            ['level', '>=', Auth::user()->roles[0]['level']]
        ], 0, 0);

        $selfPermission = Auth::user()->hasRole('webdev|super') ? false : true;
        $data['permissions'] = UserAcl::listPermissionTree($selfPermission);

        return view('apps.users.form', compact('data'), [
            'title' => __('global.button.add_attribute', [
                'attribute' => __('user.name')
            ]),
            'routeBack' => route('user.list', $request->query()),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.name') => route('user.list'),
                __('global.button.add') => '',
            ],
        ]);
    }

    /**
     * Store
     * 
     * @param App\Http\Requests\User\UserRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $input = $request->all();
        $data['active'] = (bool)$request->active;
        if ($request->hasFile('avatar'))
            $data['avatar'] = $request->file('avatar');
        $input['locked'] = (bool)$request->input('locked');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = $request->query();

        $data = User::createUser($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'user',
                'subsection' => 'create_user',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            return $this->redirectForm('user.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('user.name')
            ]));
        }

        return redirect()->back()->with('failed', User::error());
    }

    /**
     * Edit
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, int $id): View
    {
        $data['user'] = User::getUser($id);
        if (!$data['user'])
            return abort(404);

        $this->userAllowed($data['user']);
        if ($id == Auth::user()['id'])
            return abort(403);

        $data['roles'] = UserAcl::listRole([
            ['level', '>=', Auth::user()->roles[0]['level']]
        ], 0, 0);

        $selfPermission = Auth::user()->hasRole('webdev|super') ? false : true;
        $data['permissions'] = UserAcl::listPermissionTree($selfPermission);
        $data['permission_ids'] = [];
        foreach ($data['user']['permissions'] as $key => $value) {
            $data['permission_ids'][$key] = $value['name'];
        }

        return view('apps.users.form', compact('data'), [
            'title' => __('global.button.edit_attribute', [
                'attribute' => __('user.name')
            ]),
            'routeBack' => route('user.list', $request->query()),
            'breadcrumbs' => [
                __('user.menu.user_management') => '',
                __('user.name') => route('user.list'),
                __('global.button.edit') => '',
            ],
        ]);
    }

    /**
     * Update
     * 
     * @param App\Http\Requests\User\UserRequest $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UserRequest $request, int $id): RedirectResponse
    {
        $user = User::getUser($id);
        if (!$user)
            return abort(404);

        $this->userAllowed($user);
        if ($id == Auth::user()['id'])
            return abort(403);

        $input = $request->all();
        $data['active'] = (bool)$request->active;
        if ($request->hasFile('avatar'))
            $data['avatar'] = $request->file('avatar');
        $input['locked'] = (bool)$request->input('locked');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = $request->query();
        $oldData = User::getUser($id);

        $data = User::updateUser($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'user',
                'subsection' => 'update_user',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            return $this->redirectForm('user.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('user.name')
            ]));
        }

        return redirect()->back()->with('failed', UserAcl::error());
    }

    /**
     * Activate
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function activate(Request $request, int $id): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $data = User::activateAccount($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'user',
                'subsection' => $data['active'] ? 'activate' : 'inactivate',
                'attribute' => [
                    'icon' => $data['active'] ? 'fi fi-sr-badge-check' : 'fi fi-rs-circle-xmark',
                    'color' => $data['active'] ? 'success' : 'warning'
                ],
                'content' => $data,
            ]);

            return back()->with('success', __('user.alert.activate'));
        }

        return redirect()->back()->with('failed', User::error());
    }

    /**
     * force Delete
     * 
     * @param int $id
     * 
     * @return \Illuminate\Http\Response
     */
    public function forceDelete(int $id)
    {
        $oldData = User::getUser($id);
        $delete = User::deleteUser(['id' => $id]);

        if ($delete) {

            User::createUserLog([
                'ip_address' => request()->ip(),
                'user_id' => Auth::user()['id'],
                'section' => 'user',
                'subsection' => 'delete_user',
                'attribute' => [
                    'icon' => 'fi fi-rr-trash',
                    'color' => 'danger'
                ],
                'content' => $oldData,
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('user.name')
            ]));
        } else {
            $this->setError(User::error());
        }
        
        return $this->done()->output;
    }

    /**
     * PROFILE
     * =========================================================================
     */

    /**
     * Profile
     * 
     * @return \Illuminate\View\View 
     */
    public function profile(): View
    {
        $id = Auth::user()['id'];
        $data['user'] = User::getUser($id);

        return view('apps.users.profile', compact('data'), [
            'title' => __('user.profile.name'),
            'breadcrumbs' => [
                __('user.profile.name') => ''
            ],
        ]);
    }

    /**
     * Update Profile
     * 
     * @param \App\Http\Requests\User\ProfileRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(ProfileRequest $request): RedirectResponse
    {
        if ($request->old_password && !Hash::check($request->old_password, Auth::user()->password)) {
            return back()->with('warning', __('user.profile.alert.old_password_wrong'));
        }

        $input = $request->all();
        $id = Auth::user()['id'];
        $input['updated_by'] = $id;
        $oldData = User::getUser($id);

        if ($request->hasFile('avatar')) {
            $input['avatar'] = $request->file('avatar');
        }

        $data = User::updateUser(['id' => $id], $input);

        if ($request->old_password && Hash::check($request->old_password, Auth::user()->password)) { 
            if (Auth::attempt([
                'email' => Auth::user()->email,
                'password' => $request->password
            ])) {

                return back()->with('success', __('alert.text.update_success', [
                    'attribute' => __('user.profile.name')
                ]));
            }
        }

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $id,
                'section' => 'user',
                'subsection' => 'update_profile',
                'attribute' => [
                    'icon' => 'fi fi-rr-user',
                    'color' => 'success'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data
                ],
            ]);

            return redirect()->back()->with('success', __('alert.text.update_success', [
                'attribute' => __('user.profile.name')
            ]));
        }

        return redirect()->back()->with('failed', User::error());
    }

    /**
     * Change Avatar
     * 
     * @param \App\Http\Requests\User\ChangeAvatarRequest $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function changeAvatar(ChangeAvatarRequest $request): RedirectResponse
    {
        $id = Auth::user()['id'];
        $input['updated_by'] = $id;
        $oldData = User::getUser($id);

        if ($request->hasFile('avatar')) {
            $input['avatar'] = $request->file('avatar');
        }

        $data = User::changeAvatar(['id' => $id], $input);

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $id,
                'section' => 'user',
                'subsection' => 'change_avatar',
                'attribute' => [
                    'icon' => 'fi fi-rr-camera',
                    'color' => 'success'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data
                ],
            ]);

            return redirect()->back()->with('success', __('alert.text.update_success', [
                'attribute' => __('user.data.field_name.avatar')
            ]));
        }

        return redirect()->back()->with('failed', User::error());
    }

    /**
     * Remove Avatar
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeAvatar(Request $request)
    {
        $id = Auth::user()['id'];
        $input['updated_by'] = $id;
        $oldData = User::getUser($id);

        $data = User::removeAvatar(['id' => $id], $input);

        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $id,
                'section' => 'user',
                'subsection' => 'remove_avatar',
                'attribute' => [
                    'icon' => 'fi fi-rr-camera',
                    'color' => 'danger'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data
                ],
            ]);

            $this->setMessage(__('alert.text.delete_success', [
                'attribute' => __('user.data.field_name.avatar')
            ]));
        } else {
            $this->setError(UserAcl::error());
        }

        return $this->done()->output;
    }

    /**
     * Send Mail Verification
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendMailVerification(Request $request): RedirectResponse
    {
        $email = Auth::user()['email'];
        $expired = now()->format('YmdHis');

        try {

            if (Auth::user()['email_verified']) {
                return back()->with('warning', __('user.alert.email_already_verified'));
            }
            
            $encrypt = Crypt::encrypt($email);
            Mail::to($email)->send(new EmailVerification([
                'title' => __('user.mail.verification.name'),
                'name' => Auth::user()['name'],
                'email' => $email,
                'expired' => $expired,
                'link' => route('user.profile.email.verification', ['email' => $encrypt, 'expired' => $expired]),
            ]));
    
            return back()->with('info', __('user.alert.send_verification_mail'));

        } catch (Exception $e) {
            return back()->with('failed', $e->getMessage());
        }
    }

    /**
     * Verified
     *
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verified(Request $request): RedirectResponse
    {
        $email = Crypt::decrypt($request->route('email'));
        $expired = $request->route('expired');

        if (User::getUser(['email' => $email])['email_verified']) {
            return back()->with('warning', __('user.alert.email_already_verified'));
        }

        if ($expired >= now()->addHours(3)->format('YmdHis')) {
            return redirect()->route('user.profile')->with('warning', __('alert.text.link_expired'));
        }

        $verified = User::verificationEmail($email);

        if ($verified) {
            return redirect()->route('user.profile')->with('success', __('user.alert.verification_mail'));
        }

        return redirect()->route('user.profile')->with('failed', User::error());
    }

    /**
     * OTHER
     * =========================================================================
     */

    /**
     * user allowed
     * 
     * @param object $user
     * 
     * @return mixed|void
     */
    private function userAllowed(object $user)
    {
        if (isset($user['roles'][0]) && $user['roles'][0]['level'] < Auth::user()['roles'][0]['level'])
            return abort(403);
    }
}
