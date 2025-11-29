<?php

namespace Modules\Keycan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Keycan\Services\KeycanService as SearchConsoleService;

class SearchConsoleController extends Controller
{
    public function keywords(Request $request, $encodedSiteUrl)
    {
        // $rows = SearchConsoleService::fetchWebsitesData($encodedSiteUrl);

        // // Convert raw rows into structured format
        // $data = collect($rows)->map(function ($row) {
        //     return [
        //         'query' => $row['keys'][0] ?? null,   // query
        //         'page' => $row['keys'][1] ?? null,   // page
        //         'clicks' => $row['clicks'] ?? 0,
        //     ];
        // });

        // // Group by keyword
        // $grouped = $data->groupBy('query')->map(function ($rows, $keyword) {
        //     return [
        //         'keyword' => $keyword,
        //         'pages'   => $rows->pluck('page')->unique()->values(),
        //         'total_clicks' => $rows->sum('clicks'),
        //         'is_cannibalized' => $rows->pluck('page')->unique()->count() > 1
        //     ];
        // })->values();

        //  // Convert to collection for pagination
        // $search = $request->get('search');
        // $perPage = $request->get('perPage', 20);
        // $page = $request->get('page', 1);

        // // Filtering
        // $filtered = $grouped->filter(function ($item) use ($search) {
        //     if (!$search) return true;
        //     return str_contains(strtolower($item['keyword']), strtolower($search));
        // });

        // // Pagination manually
        // $paginated = $filtered->forPage($page, $perPage)->values();
        // $total = $filtered->count();

        // return inertia('dashboard/report', [
        //     'rows' => $rows,
        //     'siteUrl' => urldecode($encodedSiteUrl),
        //     'keywords' => $grouped,
        //     'filters' => [
        //         'search' => $search,
        //         'perPage' => $perPage,
        //         'page' => $page,
        //     ],
        //     'total' => $total,
        // ]);

        // Fetch data
        $rows = SearchConsoleService::fetchSearchAnalytics($encodedSiteUrl);
        // Build the trend dataset
        $trend = SearchConsoleService::calculateTrend($rows);

        return inertia('dashboard/report', [
            'analytics' => $rows,
            'trends' => $trend
        ]);
    }
}
