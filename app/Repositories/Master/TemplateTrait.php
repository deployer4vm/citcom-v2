<?php

namespace App\Repositories\Master;

use App\Models\Master\Api;
use App\Models\Master\Template;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait TemplateTrait
{
    /**
     * List Template Module
     *
     * @return array
     */
    public function listTemplateModule()
    {
        return config('cmsSystem.modules.template');
    }

    /**
     * Create
     *
     * @param array $input
     *
     * @return bool|array
     */
    public function createTemplate(array $input = [])
    {
        $config = $this->listTemplateModule()[$input['module']];
        $filename = Str::slug($input['filename'], '-').'.blade.php';

        switch ($input['type']) {
            case 'list':
                $file = $config['path'].'/'.$config['custom_path']['list'].'/'.$filename;
                $filepath = $config['path'].'/'.$config['custom_path']['list'].'/';
                $copyFileFrom = app_path('MainCms/resources/'.$config['path'].'/detail.blade.php');
                $copyFileTo = app_path('MainCms/resources/'.$config['path'].'/'.$config['custom_path']['list'].'/'.$filename);
                break;
            case 'detail':
                $file = $config['path'].'/'.$config['custom_path']['detail'].'/'.$filename;
                $filepath = $config['path'].'/'.$config['custom_path']['detail'].'/';
                $copyFileFrom = app_path('MainCms/resources/'.$config['path'].'/detail.blade.php');
                $copyFileTo = app_path('MainCms/resources/'.$config['path'].'/'.$config['custom_path']['detail'].'/'.$filename);
                break;
            default:
                $file = $config['path'].'/'.$config['custom_path'].'/'.$filename;
                $filepath = $config['path'].'/'.$config['custom_path'].'/';
                $copyFileFrom = app_path('MainCms/resources/'.$config['path'].'/detail.blade.php');
                $copyFileTo = app_path('MainCms/resources/'.$config['path'].'/'.$config['custom_path'].'/'.$filename);
                break;
        }

        try {

            $checkFile = app_path('MainCms/resources/'.$file);
            if (!file_exists(resource_path($filepath))) {
                File::makeDirectory(resource_path($filepath), 0755, true);
            }

            if (!file_exists(resource_path($checkFile))) {
                File::copy($copyFileFrom, $copyFileTo);
            }

            $input['filename'] = $filename;
            $input['filepath'] = $filepath;
            $create = $this->_autoResourceCreate('createTemplate', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $create;

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\TemplateTrait createTemplate() : '.$e);

            File::delete($copyFileTo);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('master.template.name')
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
    public function forceDeleteTemplate($where): bool
    {
        $oldTemplate = Template::withTrashed()->firstWhere($where);
        if (!$oldTemplate) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('master.template.name')
            ]);
            return false;
        }

        try {

            $pages = $oldTemplate->pages()->withTrashed()->count();
            $pageChilds = $oldTemplate->pageChilds()->withTrashed()->count();
            $contentSectionLists = $oldTemplate->contentSectionLists()->withTrashed()->count();
            $contentSectionCategoryDetails = $oldTemplate->contentSectionCategoryDetails()->withTrashed()->count();
            $contentSectionPostDetails = $oldTemplate->contentSectionPostDetails()->withTrashed()->count();
            $contentCategories = $oldTemplate->contentCategories()->withTrashed()->count();
            $contentPosts = $oldTemplate->contentPosts()->withTrashed()->count();
            $galleryCategoryLists = $oldTemplate->galleryCategoryLists()->withTrashed()->count();
            $galleryCategoryDetails = $oldTemplate->galleryCategoryDetails()->withTrashed()->count();
            $galleryAlbums = $oldTemplate->galleryAlbums()->withTrashed()->count();

            if ($oldTemplate['locked'] || $pages > 0 || $pageChilds > 0 || $contentSectionLists > 0 &&
                $contentSectionCategoryDetails > 0 && $contentSectionPostDetails > 0 ||
                $contentCategories > 0 || $contentPosts > 0 || $galleryCategoryLists > 0 ||
                $galleryCategoryDetails > 0 || $galleryAlbums > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('master.template.name')
                ]);
                return false;
            }

            $path = app_path('MainCms/resources/'.$oldTemplate['filepath'].$oldTemplate['filename']);
            File::delete($path);

            $oldTemplate->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Master\TemplateTrait forceDeleteTemplate() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('master.template.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
