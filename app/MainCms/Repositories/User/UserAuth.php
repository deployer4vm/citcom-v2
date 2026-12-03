<?php

namespace App\MainCms\Repositories\User;

use App\Facades\User\User;
use App\Mail\User\ActivateAccount;
use Illuminate\Support\Facades\Notification;
use App\MainCms\Mail\MemberNotification;
use App\MainCms\Models\Member\Member;
use App\MainCms\Models\Member\MemberLang;
use App\Repositories\User\UserAuth as ParentRepository;
use App\Notifications\DefaultDatabase;
use Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserAuth extends ParentRepository implements \App\MainCms\Contracts\User\UserAuth
{
    public function register(array $input): bool
    {
        $checkActivateAccount = config('cmsConfig.module.user.auth.activate_account');

        try {

            if ($checkActivateAccount) {
                $input['active'] = 1;
                $input['active_at'] = now()->format('Y-m-d H:i:s');
            }

            $input['roles'] = "member";
            $create = User::createUser($input);

            // Member
            $position = Member::max('position') + 1;

            $member = Member::create([
                'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $input['company_name']), '-')),
                'company_name' => $input['company_name'],
                'company_type' => $input['company_type'],
                'industry_id' => ',' . $input['industry_id'] . ',',
                'province_id' => $input['province_id'],
                'city_id' => $input['city_id'],
                'company_address' => $input['company_address'],
                'company_website' => $input['company_website'],
                'year_start' => $input['year_start'],
                'number_of_employees' => $input['number_of_employees'] ?? 0,
                'url_compro' => $input['url_compro'],
                'c_level_name' => $input['name'],
                'c_level_email' => $input['email'],
                'c_level_phone' => $input['phone'],
                'user_id' => $create['id'],
                'position' => $position,
                'cover' => [
                    "alt" => null,
                    "title" => null,
                    "filepath" => "",
                ],
                'banner' => [
                    "alt" => null,
                    "title" => null,
                    "filepath" => "",
                ],
                'config' => [
                    'show_industry' => 1,
                    'show_intro' => 1,
                    'show_description' => 1,
                    'show_province' => 1,
                    'show_city' => 1,
                    'show_company_address' => 1,
                    'show_company_website' => 1,
                    'show_company_phone' => 1,
                    'show_company_email' => 1,
                    'show_year_start' => 1,
                    'show_number_of_employees' => 1,
                    'show_c_level_person' => 1,
                    'show_company_category' => 1,
                    'show_company_stack' => 1,
                    'show_url_compro' => 1,
                    'show_file_compro' => 1,
                    'show_social_media' => 1,
                    'show_product' => 1,
                    'show_portofolio' => 1,

                    'show_cover' => 1,
                    'show_banner' => 1,
                    'show_custom_field' => 0,

                    //media
                    'media' => 1,
                    'media_full_action' => 1,
                    'media_paginate' => 1,
                    'media_limit' => 0,
                    'media_order_by' => 'position',
                    'media_order_type' => 'ASC',
                ],
                'seo' => [
                    'meta_title' => null,
                    'meta_keywords' => null,
                    'meta_description' => null,
                ],
                'social_media' => [
                    'facebook' => null,
                    'linkedin' => null,
                    'instagram' => null,
                    'youtube' => null
                ]
            ]);

            MemberLang::insert([
                'member_id' => $member['id'],
                'lang' => config('cmsConfig.system.languge.default'),
                'company_name' => $input['company_name'],
            ]);

            if ($member) {
                $emailCc = explode(', ', config('cmsConfig.website.default.email_cc'));

                Mail::to($input['email'])
                    ->cc($emailCc)
                    ->send(new MemberNotification([
                        'title' => 'Member Registered',
                        'email' => $input['email'],
                        'name' => $input['name'],
                        'phone' => $input['phone'],
                        'company_name' => $input['company_name'],
                    ]));
            }

            if (!$create) {
                $this->error = User::error();
                return false;
            }

            Notification::send(User::listUserNotif('app_member_register'), new DefaultDatabase([
                'from' => 'Visitor',
                'title' => 'Member Registered',
                'description' => 'New submit form register',
                'link' => route('member.list') . '?approval=0',
                'attribute' => [
                    'icon' => 'ion ion-md-mail-open',
                    'color' => 'primary'
                ]
            ]));


            // send email activate
            if ($checkActivateAccount) {
                $email = Crypt::encrypt($input['email']);
                $expired = now()->addHours(3)->format('YmdHis');
                Mail::to($input['email'])->send(new ActivateAccount([
                    'title' => __('auth.activate.mail.title'),
                    'email' => $input['email'],
                    'name' => $input['name'],
                    'expired' => $expired,
                    'link' => route('register.activate', ['email' => $email, 'expired' => $expired]),
                ]));
            }

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\UserAuth register() : ' . $e);

            $this->error = __('auth.register.alert.failed') . ' : ' . $e->getMessage();
            return false;
        }
    }
}
