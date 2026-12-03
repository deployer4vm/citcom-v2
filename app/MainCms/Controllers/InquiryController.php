<?php

namespace App\MainCms\Controllers;

use App\Base\BaseController;
use App\Facades\Inquiry;
use App\Facades\User\User;
use App\Facades\Widget;
use App\Http\Requests\Inquiry\InquiryFormRequest;
use App\Notifications\DefaultDatabase;
use App\Notifications\Inquiry\InquiryForm;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Support\Str;

class InquiryController extends BaseController
{
    public function __construct()
    {
        if (
            config('cmsConfig.website.system.is_single_page') || 
            !config('cmsConfig.module.inquiry.active')
        ) {
            return abort(404);
        }
    }

    /**
     * List
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function list(Request $request)
    {
        if (!config('cmsConfig.module.inquiry.active') && !config('cmsConfig.module.inquiry.url_list')) {
            return redirect()->route('home');
        }

        $data['cover'] = config('cmsConfig.website.default.content_cover');
        $data['banner'] = config('cmsConfig.website.default.content_banner');
        
        $filters[] = ['publish', 1];
        $filters[] = ['approval', 1];
        if (!Auth::guard()->check()) {
            $filters[] = ['public', 1];
        }

        $ordering = [];
        foreach (config('cmsConfig.module.inquiry.ordering.default') as $key => $value) {
            $ordering[] = [$key, $value];
        }

        $data['inquiries'] = Inquiry::listInquiry(
            $filters,
            config('cmsConfig.website.default.content_limit'),
            true,
            $ordering
        );

        return view('web.inquiries.list', compact('data'), [
            'title' => __('inquiry.name'),
            'breadcrumbs' => [
                __('inquiry.name') => '',
            ],
        ]);
    }

    /**
     * Read
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function read(Request $request)
    {
        $slug = collect(request()->segments())->last();
        $data['read'] = Inquiry::getInquiryModel(['slug' => $slug]);

        // check
        if (!$data['read'] || !$data['read']['publish'] || $data['read']['approval'] != 1) {
            return redirect()->route('home');
        }

        if (!$data['read']['detail']) {
            return redirect()->route('home');
        }

        if (!$data['read']['public'] && !Auth::guard()->check()) {
            return redirect()->route('login.fe')->with('warning', __('auth.alert.login_request'));
        }
        
        // fields
        $orderField = [];
        foreach (config('cmsConfig.module.inquiry.ordering.default_field') as $key => $value) {
            $orderField[] = [$key, $value];
        }
        $data['fields'] = Inquiry::listField(
            [
                ['inquiry_id', $data['read']['id']],
                ['publish',  1]
            ], 
            0,
            false,
            $orderField
        );

        // widgets
        $data['widgets'] = Widget::getTypeData(
            [
                ['widget_set', 'inquiry'],
                ['publish', 1],
                ['approval', 1],
                ['is_global', 0]
            ],
            0,
            false,
            [
                ['position', 'ASC']
            ]
        );

        // other data
        $data['custom_fields'] = $data['read']['custom_fields'];
        $data['creator'] = $data['read']['createBy']['name'];
        $data['cover'] = $data['read']['cover_src'];
        $data['banner'] = $data['read']['banner_src'];
        $data['cookie'] = Cookie::get($data['read']['slug']);

        // meta data
        $data['meta_title'] = $data['read']->fieldLang()['name'];
        if ($data['read']['seo']['meta_title']) {
            $data['meta_title'] = Str::limit(strip_tags($data['read']['seo']['meta_title']), 69);
        }

        $data['meta_description'] = config('cmsConfig.website.seo.meta_description');
        if ($data['read']['seo']['meta_description']) {
            $data['meta_description'] = $data['read']['seo']['meta_description'];
        }

        $data['meta_keywords'] = config('cmsConfig.website.seo.meta_keywords');
        if ($data['read']['seo']['meta_keywords']) {
            $data['meta_keywords'] = $data['read']['seo']['meta_keywords'];
        }

        // share
        $data['share_facebook'] = "https://www.facebook.com/share.php?u=".URL::full().
            "&title=".$data['read']->fieldLang()['name']."";
        $data['share_twitter'] = 'https://twitter.com/intent/tweet?text='.
            str_replace('#', '', $data['read']->fieldLang()['name']).'&url='.URL::full();
        $data['share_whatsapp'] = "whatsapp://send?text=".$data['read']->fieldLang()['name'].
            " ".URL::full()."";
        $data['share_linkedin'] = "https://www.linkedin.com/shareArticle?mini=true&url=".
            URL::full()."&title=".$data['read']->fieldLang()['name']."&source=".request()->root()."";
        $data['share_pinterest'] = "https://pinterest.com/pin/create/bookmarklet/?media=".
            $data['cover']."&url=".URL::full()."&is_video=false&description=".$data['read']->fieldLang()['name']."";

        // record hits
        Inquiry::updateInquiry_recordHits(['id' => $data['read']['id']]);

        return view('web.inquiries.'.$data['read']['slug'], compact('data'), [
            'title' => $data['read']->fieldLang()['name'],
            'breadcrumbs' => [
                $data['read']->fieldLang()['name'] => ''
            ],
            'recaptcha' => $data['read']['config']['form_validation_recaptcha'] && config('recaptcha.version') == 'v3' ? true : false
        ]);
    }

    /**
     * Submit Form
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submitForm(InquiryFormRequest $request, int $id)
    {
        $inquiry = Inquiry::getInquiryModel(['id' => $id]);

        // check form
        if (!$inquiry['config']['show_form']) {
            return abort(404);
        }

        // check if field is unique
        $orderField = [];
        foreach (config('cmsConfig.module.inquiry.ordering.default_field') as $key => $value) {
            $orderField[] = [$key, $value];
        }
        $fields = Inquiry::listField(
            [
                ['inquiry_id', $id],
                ['publish', 1],
                ['is_unique', 1]
            ], 
            0, 
            false,
            $orderField
        );
        if ($fields->count()) {
            $unique =  $inquiry->forms();
            foreach ($fields as $key => $value) {
                $unique->where('fields->'.$value['name'], $request->input($value['name'], ''));
            }

            if ($unique->count() > 0) {
                return redirect()->back()->with('failed', __('inquiry.inquiry_form.alert.unique_warning'));
            }
        }

        $input = $request->all();
        $input['inquiry_id'] = $id;
        $data = Inquiry::createForm($input);
        if ($data) {

            if ($inquiry['config']['lock_form']) {
                $minute = $inquiry['config']['lock_form_minute'] <= 0 ? 120 : $inquiry['config']['lock_form_minute'];
                Cookie::queue($inquiry['slug'], $inquiry->fieldLang()['name'], $minute);
            }

            $message = __('inquiry.form.alert.submit_success');
            if ($inquiry->fieldLang()['after_body']) {
                $message = strip_tags($inquiry->fieldLang()['after_body']);
            }

            try {
                
                $data['title'] = $inquiry->fieldLang()['name'];
                // send notif apps
                Notification::send(User::listUserNotif('app_inquiry_form'), new DefaultDatabase([
                    'from' => 'Visitor',
                    'title' => $inquiry->fieldLang()['name'],
                    'description' => __('inquiry.notif.inquiry_form'),
                    'link' => route('inquiry.form.list', ['inquiryId' => $id]),
                    'attribute' => [
                        'icon' => 'ion ion-md-mail-open',
                        'color' => 'primary'
                    ]
                ]));

                // send email to user
                $mailUser = User::listUserNotif('email_inquiry_form')->pluck('email')->toArray();
                $mailTo = array_merge($mailUser, (is_array($inquiry['email']) ? $inquiry['email'] : []));
                if (count($mailTo) > 0) {
                    Mail::to($mailTo)->send(new \App\Mail\Inquiry\InquiryForm($inquiry, $data));
                }

                // send email to sender
                if ($inquiry['config']['send_mail_sender'] && $input['email']) {
                    Mail::to($request->input('email'))->send(new \App\Mail\Inquiry\InquiryFormSender($inquiry, $data));
                }
                
            } catch (Exception $e) {
                Log::error('app\MainCms\Controllers\InquiryController submitForm() : '.$e);
                return redirect()->back()->with('failed', $e->getMessage());
            }

            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->with('failed', Inquiry::error());
    }

    /**
     * API
     * =========================================================================
     */
}