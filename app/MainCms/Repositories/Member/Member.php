<?php

namespace App\MainCms\Repositories\Member;

use App\Base\BaseRepository;
use App\MainCms\Models\Member\CompanyCategory;
use App\MainCms\Models\Member\CompanyIndustry;
use App\MainCms\Models\Member\CompanyStack;
use App\MainCms\Models\Member\MemberMedia;
use App\MainCms\Models\Member\Member as MMember;

class Member extends BaseRepository implements \App\MainCms\Contracts\Member
{
    use StackTrait, CategoryTrait, MemberTrait, MediaTrait, IndustryTrait;

    protected $autoResource = [
        'Member' => MMember::class,
        'Category' => CompanyCategory::class,
        'Industry' => CompanyIndustry::class,
        'Stack' => CompanyStack::class,
        'Media' => MemberMedia::class,
    ];

    protected $autoResourceSearchField = [
        'Member' => ['slug', 'company_name', 'company_website', 'c_level_name', 'c_level_position', 'category_id', 'stack_id'],
        'Category' => [],
        'Industry' => [],
        'Stack' => ['name'],
        'Media' => []
    ];
}