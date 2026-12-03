<?php

namespace App\Models\Menu;

use App\Models\Content\ContentCategory;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentSection;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Inquiry\Inquiry;
use App\Models\Page\Page;
use App\Models\User;
use App\Traits\Models\LocalizationContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Menu extends Model
{
    use HasFactory, SoftDeletes, LocalizationContent;

    protected $langForeignKey = 'menu_id';

    protected $table = 'menu';
    protected $guarded = [];

    protected $casts = [
        'config' => 'array',
    ];

    public function menuable()
    {
        return $this->morphTo();
    }

    public function langs()
    {
        return $this->hasMany(MenuLang::class, 'menu_id');
    }

    public function category()
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    public function childs()
    {
        return $this->hasMany(Menu::class, 'parent', 'id');
    }

    public function childRecursive()
    {
        return $this->childs()->with('childs');
    }

    public function getParent()
    {
        return $this->firstWhere('id', $this->parent);
    }

    public function createBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updateBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleteBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /**
     * Attributes
     * =========================================================================
     */
    public function getModuleDataAttribute()
    {
        $segment1 = request()->segment(1);
        $segments = request()->segments();

        switch ($this['module']) {
            case 'page':
                $model = Page::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['title'],
                    'route' => !$model['parent']
                        ? route('page.read.' . $model['slug'])
                        : route('page.read.child.' . $model['slug']),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'content_section':
                $model = ContentSection::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['name'],
                    'route' => route('content.section.read.' . $model['slug']),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'content_category':
                $model = ContentCategory::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['name'],
                    'route' => route('content.category.read.' . $model['section']['slug'], ['slugCategory' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'content_post':
                $model = ContentPost::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['title'],
                    'route' => route('content.post.read.' . $model['section']['slug'], ['slugPost' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'gallery_category':
                $model = GalleryCategory::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['name'],
                    'route' => route('gallery.category.read', ['slugCategory' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'gallery_album':
                $model = GalleryAlbum::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['name'],
                    'route' => route('gallery.album.read', ['slugAlbum' => $model['slug']]),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            case 'inquiry':
                $model = Inquiry::find($this['menuable_id']);
                $menuable = [
                    'title' => $this->fieldLang()['title']
                        ? $this->fieldLang()['title']
                        : $model->fieldLang()['name'],
                    'route' => route('inquiry.read.' . $model['slug']),
                    'active' => in_array($model['slug'], $segments)
                        ? true
                        : false,
                    'data' => $this
                ];
                break;

            default:
                $url = $this['config']['url'];
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    if (App::getLocale() != config('app.fallback_locale'))
                        $url = '/' . App::getLocale() . $this['config']['url'];
                }

                $langs = [];
                foreach ($this->listLanguage() as $key => $value) {
                    $langs[] = $key;
                }

                $menuable = [
                    'title' => $this->fieldLang()['title'],
                    'route' => $url,
                    'active' => (empty($segment1) || in_array($segment1, $langs))
                        ? true
                        : false,
                    'data' => $this
                ];
                break;
        }

        return $menuable;
    }

    // =========================================================================

    private function listLanguage($isMultiple = false): array
    {
        $default = App::getLocale();
        $lang = [$default => config('cmsConfig.system.language.list')[$default]];
        if ($isMultiple) {
            $lang = config('cmsConfig.system.language.list');
        }

        return $lang;
    }
}
