<?php

namespace App\MainCms\Providers;

use Illuminate\Support\Facades\Auth;
use App\MainCms\Models\Member\Member;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // migration
        $this->loadMigrationsFrom(base_path('app/MainCms/database/migrations'));

        \App\Models\Content\ContentSection::observe(\App\MainCms\Observers\ElectionSectionObserver::class);
        \App\Models\Content\ContentPost::observe(\App\MainCms\Observers\ElectionCandidateObserver::class);

        // seeder
        $this->app->register(SeedServiceProvider::class);

        View::composer('layouts.apps.includes.sidenav', function ($view) {
            $member = Member::where('user_id', Auth::user()['id'])->first();
            if ($member) {
                $view->with('memberId', $member['id']);
            }
        });

        View::composer('layouts.apps.includes.navbar', function ($view) {
            $member = Member::where('user_id', Auth::user()['id'])->first();
            if ($member) {
                $view->with('member', $member);
            }
        });

        View::composer('apps.suggest.form', function ($view) {
            $member = Member::where('user_id', Auth::user()['id'])->first();
            if ($member) {
                $view->with('memberId', $member['id']);
            }
        });

        //livewire component
        Livewire::component('content.latest-post', \App\MainCms\Livewire\Content\LatestPost::class);
        Livewire::component('document.latest-document-file', \App\MainCms\Livewire\Document\LatestDocumentFile::class);
        Livewire::component('member.latest-member', \App\MainCms\Livewire\Member\LatestMember::class);
        Livewire::component('suggest.latest-suggest', \App\MainCms\Livewire\Suggest\LatestSuggest::class);
        Livewire::component('inquiry.latest-form', \App\Livewire\Inquiry\LatestForm::class);
    }
}
