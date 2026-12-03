<?php

namespace App\Models\Master;

use App\Models\Content\ContentCategory;
use App\Models\Content\ContentPost;
use App\Models\Content\ContentSection;
use App\Models\Gallery\GalleryAlbum;
use App\Models\Gallery\GalleryCategory;
use App\Models\Page\Page;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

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
     * Relation Other Table
     * =========================================================================
     */

    public function pages()
    {
        return $this->hasMany(Page::class, 'template_id');
    }

    public function pageChilds()
    {
        return $this->hasMany(Page::class, 'template_child_id');
    }

    public function contentSectionLists()
    {
        return $this->hasMany(ContentSection::class, 'template_list_id');
    }

    public function contentSectionCategoryDetails()
    {
        return $this->hasMany(ContentSection::class, 'template_detail_category_id');
    }

    public function contentSectionPostDetails()
    {
        return $this->hasMany(ContentSection::class, 'template_detail_post_id');
    }

    public function contentCategories()
    {
        return $this->hasMany(ContentCategory::class, 'template_id');
    }

    public function contentPosts()
    {
        return $this->hasMany(ContentPost::class, 'template_id');
    }

    public function galleryCategoryLists()
    {
        return $this->hasMany(GalleryCategory::class, 'template_list_id');
    }

    public function galleryCategoryDetails()
    {
        return $this->hasMany(GalleryCategory::class, 'template_detail_id');
    }

    public function galleryAlbums()
    {
        return $this->hasMany(GalleryAlbum::class, 'template_id');
    }
}
