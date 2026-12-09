<?php

namespace App\MainCms\Controllers;

use App\Http\Controllers\Content\ContentPostController as ParentController;
use App\Facades\Content;
use App\MainCms\Models\Member\Member;
use App\Facades\Master;
use App\Facades\User\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ContentPostRequest;
use App\MainCms\Mail\AnnounceNotification;
use App\Models\Content\ContentPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\MainCms\Jobs\SendEmailJob;
use App\MainCms\Mail\PostNotification;

class ContentPostController extends ParentController
{
    public function list(Request $request, int $sectionId): View
    {
        $this->buildParams(true, [
            'category_id',
            'publish'
        ]);

        $data['section'] = Content::getSectionModel(['id' => $sectionId]);
        if (!$data['section'] || $data['section'] && !$data['section']['config']['post']) {
            return abort(404);
        }

        if ($request->input('category_id') != null) {
            $this->output['params']['filter']['category_id'] = $request->input('category_id');
        }

        if ($request->input('publish') != null) {
            $this->output['params']['filter'][] = ['publish', $request->input('publish')];
        }

        $this->output['params']['filter'][] = ['section_id', $sectionId];
        $this->output['params']['orderBy'][] = [
            $data['section']['config']['post_order_by'],
            $data['section']['config']['post_order_type']
        ];

        $managingCandidates = $request->attributes->getBoolean('managingElectionCandidates');
        if (!$managingCandidates && Auth::user()->hasRole('member') && $sectionId == 1) {
            $this->output['params']['filter'][] = ['created_by', Auth::user()->id];
        }

        $data['posts'] = Content::listPost(
            $this->output['params']['filter'],
            $this->output['params']['query']['limit'],
            true,
            $this->output['params']['orderBy']
        );
        $data['no'] = $data['posts']->firstItem();
        $data['posts']->withQueryString();

        $data['categories'] = Content::listCategory([[['section_id', $sectionId], ['publish', 1]]], 0, false);

        if (!$managingCandidates && Auth::user()->hasRole("member")) {
            return view('apps.contents.post.list', compact('data'), [
                'title' => $data['section']->fieldLang()['name'] . ' - ' . __('content.post.data.name'),
                'breadcrumbs' => [
                    __('content.name') => '',
                    __('content.section.data.name') => route('content.section.list'),
                    __('content.post.data.name') => ''
                ],
            ]);
        } else {
            $routeBack = route($managingCandidates ? 'feature.elections' : 'content.section.list');

            return view('apps.contents.post.list', compact('data'), [
                'title' => $data['section']->fieldLang()['name'] . ' - ' . __('content.post.data.name'),
                'routeBack' => $routeBack,
                'breadcrumbs' => [
                    __('content.name') => '',
                    __('content.section.data.name') => $routeBack,
                    __('content.post.data.name') => ''
                ],
            ]);
        }

    }

    public function store(ContentPostRequest $request, int $sectionId): RedirectResponse
    {
        if ($request->attributes->getBoolean('managingElectionCandidates')) {
            return parent::store($request, $sectionId);
        }

        $input = $request->all();
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['publish'] = (bool) $request->input('publish');
        $input['public'] = (bool) $request->input('public');
        $input['locked'] = (bool) $request->input('locked');
        $input['detail'] = (bool) $request->input('detail');
        $input['created_at'] = now()->format('Y-m-d H:i:s');
        $input['created_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];

        $data = Content::createPost($input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['created_by'],
                'section' => 'content',
                'subsection' => 'create_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-add',
                    'color' => 'success'
                ],
                'content' => $data,
            ]);

            if ($sectionId == 3) {
                $oneData = Content::getPostModel($data['id']);
                $memberMail = Member::where('company_email', '!=', '')->get()->pluck('company_email')->toArray();

                foreach ($memberMail as $key => $value) {
                    dispatch(new SendEmailJob($value, $oneData));
                }
            }

            if ($sectionId == 1) {
                if ($data['publish'] == 1 && $data['approval'] == 2) {
                    $emailCc = explode(', ', config('cmsConfig.website.default.email_cc'));
                    $oneData = Content::getPostModel($data['id']);

                    Mail::to($emailCc)->send(new PostNotification([
                        'title' => 'Article Published',
                        'title_article' => $oneData->fieldLang()['title'],
                        'slug' => $oneData['slug'],
                        'approval' => $oneData['approval']
                    ]));
                }
            }

            return $this->redirectForm('content.section.post.list', $input)->with('success', __('alert.text.create_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    public function update(ContentPostRequest $request, int $sectionId, int $id): RedirectResponse
    {
        if ($request->attributes->getBoolean('managingElectionCandidates')) {
            return parent::update($request, $sectionId, $id);
        }

        $input = $request->all();
        $input['section_id'] = $sectionId;
        $input['multiple_lang'] = (bool) $request->input('multiple_lang');
        $input['publish'] = (bool) $request->input('publish');
        $input['public'] = (bool) $request->input('public');
        $input['locked'] = (bool) $request->input('locked');
        $input['detail'] = (bool) $request->input('detail');
        $input['updated_at'] = now()->format('Y-m-d H:i:s');
        $input['updated_by'] = Auth::user()['id'];
        $input['query'] = ['sectionId' => $sectionId];
        $oldData = Content::getPost($id);

        $data = Content::updatePost($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => 'update_post',
                'attribute' => [
                    'icon' => 'fi fi-rr-pencil',
                    'color' => 'main'
                ],
                'content' => [
                    'old' => $oldData,
                    'new' => $data,
                ],
            ]);

            if ($sectionId == 3) {
                $oneData = Content::getPostModel($data['id']);
                $memberMail = Member::where('company_email', '!=', '')->get()->pluck('company_email')->toArray();

                foreach ($memberMail as $key => $value) {
                    dispatch(new SendEmailJob($value, $oneData));
                }
            }

            if ($sectionId == 1) {
                if ($data['publish'] == 1 && $data['approval'] == 2) {
                    $emailCc = explode(', ', config('cmsConfig.website.default.email_cc'));
                    $oneData = Content::getPostModel($data['id']);

                    Mail::to($emailCc)->send(new PostNotification([
                        'title' => 'Article Published',
                        'title_article' => $oneData->fieldLang()['title'],
                        'slug' => $oneData['slug'],
                        'approval' => $oneData['approval']
                    ]));
                }
            }

            return $this->redirectForm('content.section.post.list', $input)->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

    /**
     * Approval
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $sectionId
     * @param int $id
     * @param int $approval
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approval(Request $request, int $sectionId, int $id, int $approval): RedirectResponse
    {
        $input['updated_by'] = Auth::user()['id'];
        $input['approval'] = $approval;
        $data = Content::updatePost_Only($id, $input);
        if ($data) {
            User::createUserLog([
                'ip_address' => $request->ip(),
                'user_id' => $input['updated_by'],
                'section' => 'content',
                'subsection' => ($data['approval'] == 1 ? 'approved' : ($data['approval'] == 2 ? 'need_approval' : 'rejected')) . '_post',
                'attribute' => [
                    'icon' => $data['approval'] == 1 ? 'fi fi-rr-check' : ($data['approval'] == 2 ? 'fi fi-rs-check-circle' : 'fi fi-rr-cross-small'),
                    'color' => $data['approval'] == 1 ? 'success' : ($data['approval'] == 2 ? 'secondary' : 'danger'),
                ],
                'content' => $data,
            ]);

            if ($sectionId == 1) {
                if ($data['approval'] == 1) {
                    $mailMember = User::getUser($data['created_by'])['email'];
                    $oneData = Content::getPostModel($data['id']);

                    if ($mailMember) {
                        Mail::to($mailMember)->send(new PostNotification([
                            'title' => 'Article Published',
                            'title_article' => $oneData->fieldLang()['title'],
                            'slug' => $oneData['slug'],
                            'approval' => $oneData['approval']
                        ]));
                    }
                }
            }

            return back()->with('success', __('alert.text.update_success', [
                'attribute' => __('content.post.name')
            ]));
        }

        return redirect()->back()->with('failed', Content::error());
    }

}
