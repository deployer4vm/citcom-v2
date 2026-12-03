<?php

namespace App\Traits\Models;

use Illuminate\Support\Facades\App;

trait LocalizationContent
{
    public function fieldLang($lang = null, $isForm = false)
    {
        if (!$lang) {
            $lang = App::getLocale();
        }

        if (!$this->langForeignKey) {
            return null;
        }

        $modelLang = $this->langs()->firstWhere([
            $this->langForeignKey => $this->id,
            'lang' => $lang
        ]);

        if (!$modelLang && !$isForm) {
            $modelLang = $this->langs()->firstWhere([
                $this->langForeignKey => $this->id,
                'lang' => config('cmsConfig.system.language.default')
            ]);
        }

        return $modelLang;
    }

    public function getFieldLangAttribute()
    {
        return $this->fieldLang();
    }
}
