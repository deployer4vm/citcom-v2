<?php

namespace App\MainCms\Console\Commands;

use Illuminate\Console\Command;
use App\MainCms\Models\Member\CompanyCategory;
use App\MainCms\Models\Member\CompanyIndustry;
use App\MainCms\Models\Member\CompanyStack;
use App\MainCms\Models\Member\Member;
use Illuminate\Support\Facades\DB;

class UpdateHitsCompany extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:update-hits-company';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update hits for company categories, industries, and stacks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get all members
        $members = Member::all();

        foreach ($members as $member) {
            // Update hits for categories
            foreach ($member->categories as $category) {
                CompanyCategory::where('id', $category->category_id)
                    ->increment('hits');
            }

            // Update hits for industries
            foreach ($member->industries as $industry) {
                CompanyIndustry::where('id', $industry->industry_id)
                    ->increment('hits');
            }

            // Update hits for stacks
            foreach ($member->stacks as $stack) {
                CompanyStack::where('id', $stack->id)
                    ->increment('hits');
            }
        }

        $this->info('Hits updated successfully.');
    }
}
