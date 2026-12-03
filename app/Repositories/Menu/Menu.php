<?php

namespace App\Repositories\Menu;

use App\Base\BaseRepository;
use App\Models\Content\ContentCategory;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentSection;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Inquiry\Inquiry;
use App\Models\Menu\Menu as MMenu;
use App\Models\Menu\MenuCategory;
use App\Models\Menu\MenuLang;
use App\Models\Page\Page;
use Exception;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Menu extends BaseRepository implements \App\Contracts\Menu
{
    use CategoryTrait;

    protected $autoResource = [
        'Category' => MenuCategory::class,
        'Menu' => MMenu::class,
    ];

    protected $autoResourceSearchField = [
        'Category' => ['code', 'name'],
    ];

    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listMenu(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Menu'] = MMenu::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Menu'] = $this->autoResource['Menu']
                ->where(function ($m) use ($filter) {
                    $m = $m->whereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['title', 'description'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }
        
        $return = $this->_list(
            $this->autoResource['Menu'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Menu'] = MMenu::class;

        return $return;
    }

    /**
     * List Menu Data
     * 
     * @return array
     */
    public function listMenuData()
    {
        $categories = $this->listCategory([['active', 1]], 0, false);

        $menuData = [];
        foreach ($categories as $key => $value) {
            $menuData[$value['code']] = $value->toArray();

            $menus = $this->listMenu([
                ['category_id', $value['id']],
                ['publish', 1],
                ['approval', 1]
            ], 0, false, [['position', 'ASC']]);

            $menuData[$value['code']]['menu'] = [];
            foreach ($menus as $keyChild => $valueChild) {
                $menuData[$value['code']]['menu'][$valueChild['id']] = $this->getMenuable($valueChild['id']);
            }
        }

        return $menuData;
    }

    /**
     * Get Menuable
     * 
     * @param int $id
     * 
     * @return array
     */
    public function getMenuable(int $id)
    {
        $menu = $this->getMenuModel(['id' => $id]);
        $segment1 = request()->segment(1);
        $segments = request()->segments();

        switch ($menu['module']) {
            case 'page':
                $model = Page::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['title'],
                    'route' => !$model['parent'] ? route('page.read.'.$model['slug']) : route('page.read.child.'.$model['slug']),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'content_section':
                $model = ContentSection::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['name'],
                    'route' => route('content.section.read.'.$model['slug']),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'content_category':
                $model = ContentCategory::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['name'],
                    'route' => route('content.category.read.'.$model['section']['slug'], ['slugCategory' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'content_post':
                $model = ContentPost::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['title'],
                    'route' => route('content.post.read.'.$model['section']['slug'], ['slugPost' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'gallery_category':
                $model = GalleryCategory::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['name'],
                    'route' => route('gallery.category.read', ['slugCategory' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'gallery_album':
                $model = GalleryAlbum::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['name'],
                    'route' => route('gallery.album.read', ['slugAlbum' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;

            case 'inquiry':
                $model = Inquiry::find($menu['menuable_id']);
                $menuable = [
                    'title' => $menu->fieldLang()['title'] ? $menu->fieldLang()['title'] : 
                        $model->fieldLang()['name'],
                    'route' => route('inquiry.read.'.$model['slug']),
                    'active' => in_array($model['slug'], $segments) ? true : false,
                    'data' => $menu
                ];
                break;
            
            default:
                $url = $menu['config']['url'];
                if(!filter_var($url, FILTER_VALIDATE_URL)) {
                    if (App::getLocale() != config('app.fallback_locale'))
                    $url = '/'.App::getLocale().$menu['config']['url'];

                }

                $langs = [];
                foreach ($this->listLanguage() as $key => $value) {
                    $langs[] = $key;
                }
                
                $menuable = [
                    'title' => $menu->fieldLang()['title'],
                    'route' => $url,
                    'active' => (empty($segment1) || in_array($segment1, $langs)) ? true : false,
                    'data' => $menu
                ];
                break;
        }

        return $menuable;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getMenuModel($where)
    {
        $query = MMenu::query();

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
    public function createMenu(array $input = [])
    {
        // validation
        if ($this->createMenu_Validate($input) == false)
            return false;

        // parent path
        if (!isset($input['parent'])) {
            $input['parent'] = 0;
        }
        $parentPath = $this->createMenu_SetParentPath($input['category_id'], $input['parent']);
        $input['level'] = $parentPath['level'];
        $input['parent_path'] = $parentPath['parent_path'];

        // position
        $input['position'] = $parentPath['position'];

        // check approval
        $cfgApproval = config('cmsConfig.module.menu.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        DB::beginTransaction();

        try {

            $create = $this->_autoResourceCreate('createMenu', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            if (!$create['config']['not_from_module'] && $create['module'] && $create['menuable_id']) {
                $getMenu = $this->getMenuModel(['id' => $create['id']]);
                $associate = $this->createMenu_ModuleAssociate($input);
                $getMenu->menuable()->associate($associate);
                $getMenu->save();
            }

            // set language
            $this->createMenu_SetLanguage($create['id'], $input);
            
            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Menu\Menu createMenu() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('menu.name')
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
        private function createMenu_Validate(&$input): bool
        {
            if (isset($input['config'])) {
                $input['config'] = [
                    'url' => $input['config']['url'],
                    'target_blank' => isset($input['config']['target_blank']) ? $input['config']['target_blank'] : 0,
                    'not_from_module' => isset($input['config']['not_from_module']) ? $input['config']['not_from_module'] : 0,
                    'icon' => isset($input['config']['icon']) ? $input['config']['icon'] : 0,
                    'image' => [
                        'filepath' => isset($input['config']['image']['file']) ? $input['config']['image']['file'] : null,
                        'title' => isset($input['config']['image']['title']) ? $input['config']['image']['title'] : null,
                        'alt' => isset($input['config']['image']['alt']) ? $input['config']['image']['alt'] : null,
                    ],
                    'edit_public_menu' => isset($input['config']['edit_public_menu']) ? $input['config']['edit_public_menu'] : 0,
                    'create_child' => isset($input['config']['create_child']) ? $input['config']['create_child'] : 0,
                ];
            }

            if (isset($input['config']['not_from_module']) && $input['config']['not_from_module']) {
                $input['menuable_id'] = null;
                $input['menuable_type'] = null;
                $input['module'] = null;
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
        private function createMenu_ModuleAssociate(array $input)
        {
            switch ($input['module']) {
                case 'page':
                    $module = Page::find($input['menuable_id']);
                    break;

                case 'content_section':
                    $module = ContentSection::find($input['menuable_id']);
                    break;

                case 'content_category':
                    $module = ContentCategory::find($input['menuable_id']);
                    break;

                case 'content_post':
                    $module = ContentPost::find($input['menuable_id']);
                    break;

                case 'gallery_category':
                    $module = GalleryCategory::find($input['menuable_id']);
                    break;

                case 'gallery_album':
                    $module = GalleryAlbum::find($input['menuable_id']);
                    break;

                case 'inquiry':
                    $module = Inquiry::find($input['menuable_id']);
                    break;
                    
                default:
                    $module = null;
                    break;
            }

            return $module;
        }

        /**
         * Set Parent Path
         * 
         * @param int $categoryId
         * @param int $parent
         * 
         * @return array
         */
        private function createMenu_SetParentPath(int $categoryId, int $parent) : array
        {
            $getParent = $this->getMenu($parent);
            if (!$getParent) {
                $position = MMenu::where('category_id', $categoryId)->where('level', 0)->count();
                return [
                    'parent_path' => null,
                    'level' => 0,
                    'position' => ($position + 1)
                ];
            }

            $child = MMenu::where('category_id', $categoryId)->where('parent', $parent)->count();
            
            $parentPath = $getParent['parent_path'];
            if (!$getParent['parent_path']) {
                $parentPath = $parent.',';
            }

            $convertPath = explode(',', $parentPath);
            $convertPath = array_filter($convertPath);

            if(!in_array($getParent['id'], $convertPath)) {
                array_push($convertPath, $getParent['id']);
            }

            sort($convertPath);
            $convertPath = implode(',', $convertPath);

            return [
                'parent_path' => ','.$convertPath.',',
                'level' => $getParent['level'] + 1,
                'position' => $getParent['position'].','.($child+1),
            ];
        }

        /**
         * Set Language
         * 
         * @param int $menuId
         * @param array $input
         * 
         * @return void
         */
        private function createMenu_SetLanguage(int $menuId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                MenuLang::create([
                    'menu_id' => $menuId,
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
    public function updateMenu($where, array $input)
    {
        $oldMenu = $this->getMenu($where);
        if (!$oldMenu) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.name')
            ]);
            return false;
        }

         // validation
        if ($this->createMenu_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateMenu', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            if (!$oldMenu['config']['not_from_module'] && $oldMenu['module'] && $oldMenu['menuable_id']) {
                $getMenu = $this->getMenuModel(['id' => $oldMenu['id']]);
                $associate = $this->createMenu_ModuleAssociate($input);
                $getMenu->menuable()->associate($associate);
                $getMenu->save();
            }

            // set language
            MenuLang::where('menu_id', $oldMenu['id'])->delete();
            $this->createMenu_SetLanguage($oldMenu['id'], $input);

            DB::commit();
            return $this->getMenu($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Menu\Menu updateMenu() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('menu.name')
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
    public function updateMenu_Only($where, array $input)
    {
        $oldMenu = $this->getMenu($where);
        if (!$oldMenu) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateMenu', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getMenu($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Menu\Menu updateMenu_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('menu.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @param int $categoryId
     * 
     * @return bool 
     */
    public function updateMenu_ResetPosition(int $categoryId): bool
    {
        try {
            
            $menus = MMenu::where('category_id', $categoryId)->where('level', 0)->orderBy('id', 'ASC')->get();
            foreach ($menus as $key => $value) {
                $position = ($key+1);
                
                $childs = MMenu::where('category_id', $categoryId)->where('parent_path', 'LIKE', '%,'.$value['id'].',%')->get();
                foreach ($childs as $keyChild => $valueChild) {
                    $valueChild->update([
                        'position' => Str::replaceFirst($value['position'], $position, $valueChild['position'])
                    ]);
                }

                $value->update([
                    'position' => $position
                ]);
            }

            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Menu\Menu updateMenu_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('menu.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position
     * 
     * @param int|array $where
     * @param string position
     * @param array input
     * 
     * @return bool|array 
     */
    public function updateMenu_Position($where, string $position = 'up', array $input = [])
    {
        $oldMenu = $this->getMenu($where);
        if (!$oldMenu) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {

            $convertPosition = explode(',', $oldMenu['position']);
            $lastPosition = (int)end($convertPosition);
            $newPosition = $lastPosition-1;
            if ($position == 'down') {
                $newPosition = $lastPosition+1;
            }
            $countPosition = count($convertPosition)-1;
            $convertPosition[$countPosition] = $newPosition;
            $formatNewPosition = implode(',', $convertPosition);

            // update
            $updateToUp = MMenu::firstWhere([
                'parent' => $oldMenu['parent'],
                'level' => $oldMenu['level'],
                'position' => $formatNewPosition
            ]);
            $updateToDown = MMenu::firstWhere(['id' => $oldMenu['id']]);

            $childToUp = MMenu::where('category_id', $oldMenu['category_id'])->where('parent_path', 'LIKE', '%,'.$updateToUp['id'].',%')->get();
            $childToDown = MMenu::where('category_id', $oldMenu['category_id'])->where('parent_path', 'LIKE', '%,'.$oldMenu['id'].',%')->get();

            foreach ($childToUp as $key => $value) {
                $value->update([
                    'updated_by' => $input['updated_by'],
                    'position' => Str::replaceFirst($formatNewPosition, $oldMenu['position'], $value['position'])
                ]);
            }
            foreach ($childToDown as $key => $value) {
                $value->update([
                    'updated_by' => $input['updated_by'],
                    'position' => Str::replaceFirst($oldMenu['position'], $formatNewPosition, $value['position'])
                ]);
            }

            $updateToUp->update([
                'updated_by' => $input['updated_by'],
                'position' => $oldMenu['position']
            ]);
            $updateToDown->update([
                'updated_by' => $input['updated_by'],
                'position' => $formatNewPosition
            ]);

            DB::commit();
            return $this->getMenu($oldMenu['id']);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Menu\Menu updateMenu_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('menu.name')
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
    public function forceDeleteMenu($where): bool
    {
        $oldMenu = MMenu::withTrashed()->firstWhere($where);
        if (!$oldMenu) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('menu.name')
            ]);
            return false;
        }

        try {

            if ($oldMenu['locked'] || $oldMenu->childs()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('menu.name')
                ]);
                return false;
            }
            
            $oldMenu->langs()->delete();
            $oldMenu->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Menu\Menu forceDeleteMenu() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('menu.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}