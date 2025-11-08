<?php

namespace App\Http\Controllers;

use App\Models\Analytics;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
       //  បង្ហាញទិន្នន័យសរុប
    public function index(Request $request)
    {
        // ទាញទិន្នន័យសរុប
        $totalViews = Analytics::count();
        $uniqueVisitors = Analytics::distinct('ip_address')->count('ip_address');
        $mostViewedArticles = Analytics::select('article_id', DB::raw('COUNT(*) as views'))
            ->groupBy('article_id')
            ->orderByDesc('views')
            ->with('article')
            ->take(5)
            ->get();

        // បង្ហាញចំនួន view តាមប្រទេស
        $viewsByCountry = Analytics::select('country', DB::raw('COUNT(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->get();

        // បង្ហាញចំនួន view តាមថ្ងៃ (7 ថ្ងៃចុងក្រោយ)
        $viewsByDay = Analytics::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'summary' => [
                'total_views' => $totalViews,
                'unique_visitors' => $uniqueVisitors,
            ],
            'top_articles' => $mostViewedArticles,
            'views_by_country' => $viewsByCountry,
            'views_by_day' => $viewsByDay
        ], 200);
    }

    //  រក្សាទុកការមើលអត្ថបទ
    public function storeView(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'country'    => 'nullable|string|max:100',
            'device'     => 'nullable|string|max:100',
        ]);

        Analytics::create([
            'article_id' => $validated['article_id'],
            'ip_address' => $request->ip(),
            'country'    => $validated['country'] ?? 'Unknown',
            'device'     => $validated['device'] ?? $request->header('User-Agent'),
            'created_at'  => now(),
        ]);

        return response()->json(['message' => 'View recorded successfully'], 201);
    }
}
