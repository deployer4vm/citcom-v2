<?php

namespace App\Http\Controllers\Feature;

use App\Base\BaseController;
use Exception;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class VisitorController extends BaseController
{
    public function __construct()
    {
        if (!config('cmsConfig.module.feature.active_childs.visitor')) {
            return abort(404);
        }
    }

    /**
     * Index
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $data = [];

        if (!config('cmsConfig.website.seo.google_analytic_property_id')) {
            $data['error'] = __('feature.visitor.alert.property_id_is_null');
        }

        return view('apps.features.visitor', compact('data'), [
            'title' => __('feature.visitor.name'),
            'breadcrumbs' => [
                __('feature.name') => '',
                __('feature.visitor.name') => ''
            ],
        ]);
    }

    /**
     * Data
     * 
     * @param \Illuminate\Http\Request $request
     * 
     * @return array
     */
    public function data(Request $request): array
    {
        $periode  = $this->filterPeriode($request);

        try {

            foreach (Analytics::fetchUserTypes($periode) as $key => $value) {
                $this->output['data']['user_type'][$key] = [
                    'label' => $value['newVsReturning'] ? strtoupper($value['newVsReturning']) : 'NOT KNOW',
                    'value' => $value['activeUsers']
                ];
            }

            foreach (Analytics::fetchTopBrowsers($periode) as $key => $value) {
                $this->output['data']['top_browser'][$key] = [
                    'x' => $value['browser'],
                    'y' => $value['screenPageViews']
                ];
            }

            foreach (Analytics::fetchTotalVisitorsAndPageViews($periode) as $key => $value) {
                $this->output['data']['visitor_view'][$key] = [
                    'date' => Carbon::parse($value['date'])->format('Y-m-d'),
                    'value' => $value['activeUsers']
                ];
            }

            $this->output['data']['visitor_page'] = Analytics::fetchVisitorsAndPageViews($periode)
                ->take(5)->sortbydesc('visitors');
            $this->output['data']['most_visited_page'] = Analytics::fetchMostVisitedPages($periode)
                ->take(5);

        } catch (Exception $e) {
            $this->setError($e->getMessage());
            Log::error('Google Analytics Error : '.$e->getMessage());
        }

        return $this->done()->output;
    }

        /**
         * Filter Periode
         * 
         * @param \Illuminate\Http\Request $request
         * 
         * @return object
         */
        private function filterPeriode(Request $request): object
        {
            $periode = $request->input('periode', '');

            if ($periode == 'today') {
                $start = now()->today();
                $end = now()->today();
            }

            if ($periode == 'current_week') {
                $start = now()->startOfWeek();
                $end = now()->endOfWeek();
            }

            if ($periode == 'latest_week') {
                $start = now()->subWeek()->startOfWeek();
                $end = now()->subWeek()->endOfWeek();
            }

            if ($periode == 'current_month') {
                $start = now()->startOfMonth();
                $end = now()->endOfMonth();
            }

            if ($periode == 'latest_month') {
                $start = now()->parse('-1 months')->startOfMonth();
                $end = now()->parse('-1 months')->endOfMonth();
            }

            if ($periode == 'current_year') {
                $start = now()->startOfYear();
                $end = now()->endOfYear();
            }

            if ($periode == 'current_year') {
                $start = now()->startOfYear();
                $end = now()->endOfYear();
            }

            if ($periode == 'latest_year') {
                $start = now()->parse('-1 years')->startOfYear();
                $end = now()->parse('-1 years')->endOfYear();
            }

            $getPeriode = Period::days(7);
            if ($periode != '') {
                $getPeriode = Period::create($start, $end);
            }

            return $getPeriode;
        }

    /**
     * Data Last Week
     * 
     * @return array
     */
    public function dataLastWeek(): array
    {
        $periode = Period::days(7);

        try {
            
            foreach (Analytics::fetchTotalVisitorsAndPageViews($periode) as $key => $value) {
                $this->output['data']['visitor_view'][$key] = [
                    'date' => Carbon::parse($value['date'])->format('Y-m-d'),
                    'value' => $value['activeUsers']
                ];
            }

        } catch (Exception $e) {
            $this->setError($e->getMessage());
            Log::error('Google Analytics Error (Last Week) : '.$e->getMessage());
        }

        return $this->done()->output;
    }
}
