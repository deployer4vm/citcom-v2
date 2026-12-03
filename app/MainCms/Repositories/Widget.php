<?php

namespace App\MainCms\Repositories;

use App\Facades\Banner as FacadesBanner;
use App\Facades\Content;
use App\Facades\Gallery;
use App\Facades\Inquiry as FacadesInquiry;
use App\Facades\Page as FacadesPage;
use App\MainCms\Models\Member\Member as modelMember;
use App\MainCms\Facades\Member as FacadeMember;
use App\MainCms\Models\Member\Member;
use App\Models\Banner\Banner;
use App\Models\Content\ContentCategory;
use App\Models\Content\ContentSection;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Inquiry\Inquiry;
use App\Models\Page\Page;
use App\Models\Widget\Widget as MWidget;
use App\Models\Widget\WidgetLang;
use App\Repositories\Widget as ParentRepository;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Widget extends ParentRepository implements \App\MainCms\Contracts\Widget
{
    public function getTypeData(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        $widgets = $this->listWidget($filter, $limit, $withPaginate, $orderBy);
        $setData = [];

        foreach ($widgets as $key => $value) {

            $ordering = [];
            $filters = [];

            if (isset($value['config']['order_by'])) {
                $ordering[] = [$value['config']['order_by'], $value['config']['order_type']];
            }

            $setData[$value['code']] = $value;
            switch ($value['type']) {
                case 'page':
                    $page = FacadesPage::getPageModel(['id' => $value['moduleable_id']]);
                    $childs = FacadesPage::listPage(
                        [
                            'parent_path' => $value['moduleable_id'],
                            ['publish', 1],
                            ['approval', 1],
                        ],
                        $value['content']['child_limit'],
                        false,
                        $ordering
                    );
                    $media = $value['content']['with_media'] ? FacadesPage::listMedia(
                        [
                            ['page_id', $page['id']],
                            ['publish', 1],
                        ],
                        $page['config']['media_limit'],
                        $page['config']['media_paginate'] ? true : false,
                        [
                            [$page['config']['media_order_by'], $page['config']['media_order_type']],
                        ]
                    ) : [];

                    $setData[$value['code']]['module'] = [
                        'page' => $page,
                        'childs' => $childs,
                        'medias' => $media,
                    ];
                    break;

                case 'content_section':

                    $section = Content::getSectionModel(['id' => $value['moduleable_id']]);

                    $filters[] = ['section_id', $section['id']];
                    $filters[] = ['publish', 1];
                    $filters[] = ['approval', 1];
                    $categories = Content::listCategory(
                        $filters,
                        $value['content']['category_limit'],
                        false,
                        $ordering
                    );

                    if ($value['content']['post_selected']) {
                        $filters[] = ['selected', 1];
                    }

                    if ($value['content']['post_hits']) {
                        $ordering[] = ['hits', 'DESC'];
                    }

                    if ($value['widget_set'] == 'page') {
                        $filters['category_id'] = 7;
                    }

                    $posts = Content::listPost(
                        $filters,
                        $value['content']['post_limit'],
                        false,
                        $ordering
                    );

                    $setData[$value['code']]['module'] = [
                        'section' => $section,
                        'categories' => $categories,
                        'posts' => $posts,
                    ];
                    break;

                case 'content_category':

                    $category = Content::getCategoryModel(['id' => $value['moduleable_id']]);

                    $filters['category_id'] = $category['id'];
                    $filters[] = ['publish', 1];
                    $filters[] = ['approval', 1];
                    if ($value['content']['post_selected']) {
                        $filters[] = ['selected', 1];
                    }
                    if ($value['content']['post_hits']) {
                        $ordering[] = ['hits', 'DESC'];
                    }

                    $posts = Content::listPost(
                        $filters,
                        $value['content']['post_limit'],
                        false,
                        $ordering
                    );

                    $setData[$value['code']]['module'] = [
                        'category' => $category,
                        'posts' => $posts,
                    ];

                    break;

                case 'banner':
                    $banner = FacadesBanner::getBannerModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'banner' => $banner,
                        'files' => FacadesBanner::listFile(
                            [
                                ['banner_id', $banner['id']],
                                ['publish', 1],
                            ],
                            $value['content']['limit'],
                            false,
                            $ordering
                        ),
                    ];
                    break;

                case 'gallery_category':
                    $category = Gallery::getCategoryModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'category' => $category,
                        'albums' => Gallery::listAlbum(
                            [
                                ['category_id', $category['id']],
                                ['publish', 1],
                                ['approval', 1],
                            ],
                            $value['content']['album_limit'],
                            false,
                            $ordering
                        ),
                    ];
                    break;

                case 'gallery_album':
                    $album = Gallery::getAlbumModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'album' => $album,
                        'files' => Gallery::listFile(
                            [
                                ['album_id', $album['id']],
                                ['publish', 1],
                            ],
                            $value['content']['file_limit'],
                            false,
                            $ordering
                        ),
                    ];
                    break;

                case 'inquiry':
                    $inquiry = FacadesInquiry::getInquiryModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'inquiry' => $inquiry,
                        'fields' => FacadesInquiry::listField(
                            [
                                ['inquiry_id', $inquiry['id']],
                                ['publish', 1],
                            ],
                            0,
                            false,
                            $ordering
                        ),
                    ];
                    break;

                case 'member':
                    $filters[] = ['approval', 1];

                    $categories = FacadeMember::listCategory(
                        [],
                        $value['content']['category_limit'],
                        false,
                    );

                    $stacks = FacadeMember::listStack(
                        [],
                        0,
                        false
                    );

                    if ($value['content']['post_selected']) {
                        $filters[] = ['selected', 1];
                    }

                    if ($value['content']['post_hits']) {
                        $ordering[] = ['hits', 'DESC'];
                    }

                    // $members = FacadeMember::listMember(
                    //     $filters,
                    //     $value['content']['post_limit'],
                    //     false,
                    //     $ordering
                    // );

                    $members = modelMember::inRandomOrder()->paginate($value['content']['post_limit']);

                    $setData[$value['code']]['module'] = [
                        'categories' => $categories,
                        'stacks' => $stacks,
                        'members' => $members,
                    ];
                    break;

                default:
                    $setData[$value['code']]['module'] = [];
                    break;
            }
        }

        return $setData;
    }

    public function createWidget(array $input = [])
    {
        // validation
        if ($this->createWidget_Validate($input) == false) {
            return false;
        }

        // check approval
        $cfgApproval = config('cmsConfig.module.widget.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $position = MWidget::max('position') + 1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createWidget', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            if ($input['type'] != 'text') {
                $getWidget = $this->getWidgetModel(['id' => $create['id']]);
                $associate = $this->createWidget_ModuleAssociate($input);
                $getWidget->moduleable()->associate($associate);
                $getWidget->save();
            }

            // copy view
            $setPath = 'MainCms/resources/views/web/widget/';
            $templateName = $input['code'] . '.blade.php';
            if (!file_exists(app_path($setPath . $templateName))) {
                File::copy(
                    app_path($setPath . 'example.blade.php'),
                    app_path($setPath . $templateName)
                );
            }

            // set language
            $this->createWidget_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            File::delete(app_path('MainCms/resources/views/web/widget/' . $input['code'] . '.blade.php'));

            Log::error('app\Repositories\Widget createWidget() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('widget.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    private function createWidget_Validate(&$input): bool
    {
        if (isset($input['code'])) {
            $input['code'] = Str::slug($input['code'], '_');
        }

        switch ($input['type']) {
            case 'page':
                $input['content'] = [
                    'child_limit' => $input['content']['child_limit'] ?? 0,
                    'with_media' => isset($input['content']['with_media']) ? $input['content']['with_media'] : 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'content_section':
                $input['content'] = [
                    'category_limit' => $input['content']['category_limit'] ?? 0,
                    'post_limit' => $input['content']['post_limit'] ?? 0,
                    'post_selected' => isset($input['content']['post_selected']) ? $input['content']['post_selected'] : 0,
                    'post_hits' => isset($input['content']['post_hits']) ? $input['content']['post_hits'] : 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'content_category':
                $input['content'] = [
                    'post_limit' => $input['content']['post_limit'] ?? 0,
                    'post_selected' => isset($input['content']['post_selected']) ? $input['content']['post_selected'] : 0,
                    'post_hits' => isset($input['content']['post_hits']) ? $input['content']['post_hits'] : 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'banner':
                $input['content'] = [
                    'limit' => $input['content']['limit'] ?? 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'gallery_category':
                $input['content'] = [
                    'album_limit' => $input['content']['album_limit'] ?? 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'gallery_album':
                $input['content'] = [
                    'file_limit' => $input['content']['file_limit'] ?? 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'inquiry':
                $input['content'] = [
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            case 'member':
                $input['content'] = [
                    'category_limit' => $input['content']['category_limit'] ?? 0,
                    'post_limit' => $input['content']['post_limit'] ?? 0,
                    'post_selected' => isset($input['content']['post_selected']) ? $input['content']['post_selected'] : 0,
                    'post_hits' => isset($input['content']['post_hits']) ? $input['content']['post_hits'] : 0,
                    'url' => $input['content']['url'] ?? null,
                ];
                break;

            default:
                $input['content'] = [
                    'image' => [
                        'filepath' => Str::replace(url('/storage'), '', $input['content']['image']['file']) ?? null,
                        'title' => $input['content']['image']['title'] ?? null,
                        'alt' => $input['content']['image']['alt'] ?? null,
                    ],
                    'url' => $input['content']['url'] ?? null,
                ];
                break;
        }

        $input['config'] = [
            'order_by' => isset($input['config']['order_by']) ? $input['config']['order_by'] : null,
            'order_type' => isset($input['config']['order_type']) ? $input['config']['order_type'] : null,
            'show_image' => isset($input['config']['show_image']) ? $input['config']['show_image'] : 0,
            'show_url' => isset($input['config']['show_url']) ? $input['config']['show_url'] : 0,
            'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,
        ];

        if (isset($input['cf_name'])) {
            $customField = [];
            foreach ($input['cf_name'] as $key => $value) {
                $customField[$value] = $input['cf_value'][$key];
            }

            $input['custom_fields'] = $customField;
        }

        return true;
    }

    private function createWidget_ModuleAssociate(array $input)
    {
        switch ($input['type']) {
            case 'page':
                $module = Page::find($input['moduleable_id']);
                break;

            case 'content_section':
                $module = ContentSection::find($input['moduleable_id']);
                break;

            case 'content_category':
                $module = ContentCategory::find($input['moduleable_id']);
                break;

            case 'banner':
                $module = Banner::find($input['moduleable_id']);
                break;

            case 'gallery_category':
                $module = GalleryCategory::find($input['moduleable_id']);
                break;

            case 'gallery_album':
                $module = GalleryAlbum::find($input['moduleable_id']);
                break;

            case 'inquiry':
                $module = Inquiry::find($input['moduleable_id']);
                break;

            case 'member':
                $module = Member::find($input['moduleable_id']);
                break;

            default:
                $module = null;
                break;
        }

        return $module;
    }

    /**
     * Set Language
     *
     * @param int $widgetId
     * @param array $input
     *
     * @return void
     */
    private function createWidget_SetLanguage(int $widgetId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            WidgetLang::create([
                'widget_id' => $widgetId,
                'lang' => $key,
                'title' => $input['title_' . $key],
                'description' => $input['description_' . $key],
            ]);
        }
    }

    public function updateWidget($where, array $input)
    {
        $oldWidget = $this->getWidget($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name'),
            ]);
            return false;
        }

        // validation
        if ($this->createWidget_Validate($input) == false) {
            return false;
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateWidget', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            WidgetLang::where('widget_id', $oldWidget['id'])->delete();
            $this->createWidget_SetLanguage($oldWidget['id'], $input);

            DB::commit();
            return $this->getWidget($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Widget updateWidget() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('widget.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }
}
