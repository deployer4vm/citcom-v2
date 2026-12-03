<?php

namespace App\Repositories;

use App\Base\BaseRepository;
use App\Facades\Banner as FacadesBanner;
use App\Facades\Content;
use App\Facades\Gallery;
use App\Facades\Inquiry as FacadesInquiry;
use App\Facades\Page as FacadesPage;
use App\Models\Banner\Banner;
use App\Models\Content\ContentCategory;
use App\Models\Content\ContentSection;
use App\Models\Document\Document;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Inquiry\Inquiry;
use App\Models\Page\Page;
use App\Models\Widget\Widget as MWidget;
use App\Models\Widget\WidgetLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Widget extends BaseRepository implements \App\Contracts\Widget
{
    protected $autoResource = [
        'Widget' => MWidget::class
    ];

    protected $autoResourceSearchField = [
        'Widget' => ['code'],
    ];

    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listWidget(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Widget'] = MWidget::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Widget'];
            $this->autoResource['Widget'] = $this->autoResource['Widget']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Widget'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Widget'] = MWidget::class;

        return $return;
    }

    /**
     * Get Type Data
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function getTypeData(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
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
                            ['publish',  1]
                        ],
                        $page['config']['media_limit'],
                        $page['config']['media_paginate'] ? true : false,
                        [
                            [$page['config']['media_order_by'], $page['config']['media_order_type']]
                        ]
                    ) : [];

                    $setData[$value['code']]['module'] = [
                        'page' => $page,
                        'childs' => $childs,
                        'medias' => $media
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
                                ['publish', 1]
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
                                ['approval', 1]
                            ],
                            $value['content']['album_limit'],
                            false,
                            $ordering
                        )
                    ];
                    break;

                case 'gallery_album':
                    $album = Gallery::getAlbumModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'album' => $album,
                        'files' => Gallery::listFile(
                            [
                                ['album_id', $album['id']],
                                ['publish', 1]
                            ],
                            $value['content']['file_limit'],
                            false,
                            $ordering
                        )
                    ];
                    break;

                case 'inquiry':
                    $inquiry = FacadesInquiry::getInquiryModel(['id' => $value['moduleable_id']]);
                    $setData[$value['code']]['module'] = [
                        'inquiry' => $inquiry,
                        'fields' => FacadesInquiry::listField(
                            [
                                ['inquiry_id', $inquiry['id']],
                                ['publish', 1]
                            ],
                            0,
                            false,
                            $ordering
                        ),
                    ];
                    break;

                default:
                    $setData[$value['code']]['module'] = [];
                    break;
            }
        }

        return $setData;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getWidgetModel($where)
    {
        $query = MWidget::query();

        if (isset($where['with']) && is_array($where['with'])) {
            $query->with($where['with']);
        }

        if (is_array($where)) {
            $result = $query->firstWhere($where);
        } else {
            $result = $query->findOrFail($where);
        }

        return $result;
    }

    /**
     * Create
     *
     * @param array $input
     *
     * @return bool|array
     */
    public function createWidget(array $input = [])
    {
        // validation
        if ($this->createWidget_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.widget.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $position = MWidget::max('position')+1;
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
            $templateName = $input['code'].'.blade.php';
            if (!file_exists(app_path($setPath.$templateName))) {
                File::copy(app_path($setPath.'example.blade.php'),
                    app_path($setPath.$templateName));
            }

            // set language
            $this->createWidget_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            File::delete(app_path('MainCms/resources/views/web/widget/'.$input['code'].'.blade.php'));

            Log::error('app\Repositories\Widget createWidget() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Validate
         *
         * @param array $input
         *
         * @return bool
         */
        private function createWidget_Validate(&$input): bool
        {
            if (isset($input['code'])) {
                $input['code'] = Str::slug($input['code'], '_');
            }

            switch ($input['type']) {
                case 'document':
                    $input['content'] = [
                        'file_limit' => $input['content']['file_limit'] ?? null,
                    ];
                    break;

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

        /**
         * Module Associate
         *
         * @param array $input
         *
         * @return mixed
         */
        private function createWidget_ModuleAssociate(array $input)
        {
            switch ($input['type']) {
                case 'document':
                    $module = Document::find($input['moduleable_id']);
                    break;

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
                    'title' => $input['title_'.$key],
                    'description' => $input['description_'.$key],
                ]);
            }
        }

    /**
     * Update
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array
     */
    public function updateWidget($where, array $input)
    {
        $oldWidget = $this->getWidget($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name')
            ]);
            return false;
        }

         // validation
        if ($this->createWidget_Validate($input) == false)
            return false;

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

            Log::error('app\Repositories\Widget updateWidget() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Only
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array
     */
    public function updateWidget_Only($where, array $input)
    {
        $oldWidget = $this->getWidget($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateWidget', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getWidget($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Widget updateWidget_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position Drag
     *
     * @param int|array $where
     * @param int $position
     *
     * @return bool|array|object
     */
    public function updateWidget_PositionDrag($where, int $position)
    {
        $oldWidget = $this->getWidgetModel($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name')
            ]);
            return false;
        }

        try {

            $oldWidget->position = $position;
            if (Auth::guard()->check()) {
                $oldWidget->updated_by = Auth::user()['id'];
            }
            $oldWidget->save();

            return $oldWidget;

        } catch (Exception $e) {

            Log::error('app\Repositories\Widget updateWidget_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     * @return bool
     */
    public function updateWidget_ResetPosition(): bool
    {
        try {

           $widgets = MWidget::all();
           foreach ($widgets as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Widget updateWidget_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array|object
     */
    public function updateWidget_Position($where, int $position)
    {
        $oldWidget = $this->getWidgetModel($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                MWidget::where('position', $position)
                    ->update([
                        'position' => $oldWidget['position'],
                    ]);

                $oldWidget->position = $position;
                if (Auth::guard()->check()) {
                    $oldWidget->updated_by = Auth::user()['id'];
                }
                $oldWidget->save();

                return $oldWidget;

            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('widget.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\Repositories\Widget updateWidget_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteWidget($where): bool
    {
        $oldWidget = MWidget::withTrashed()->firstWhere($where);
        if (!$oldWidget) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('widget.name')
            ]);
            return false;
        }

        try {

            if ($oldWidget['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('widget.name')
                ]);
                return false;
            }

            File::delete(app_path('MainCms/resources/views/web/widget/'.$oldWidget['code'].'.blade.php'));

            $oldWidget->langs()->delete();
            $oldWidget->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Widget forceDeleteWidget() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('widget.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
