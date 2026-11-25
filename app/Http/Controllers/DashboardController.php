<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Contact;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {

    $stats = Cache::remember('dashboard.stats', 600, fn () => [
        'total'     => Post::count(),
        'published' => Post::published()->count(),
        'draft'     => Post::draft()->count(),
        'trashed'   => Post::onlyTrashed()->count(),
    ]);

        return view('dashboard', [

            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs'  => DB::table('failed_jobs')->count(),
            
            'cacheStatus' => collect(['dashboard.stats', 'api.categories', 'blog.categories', 'blog.technologies'])
            ->mapWithKeys(fn ($key) => [$key => Cache::has($key)]),

            'totalPosts'     => $stats['total'],
            'totalPublished' => $stats['published'],
            'totalDraft'     => $stats['draft'],
            'totalTrashed'   => $stats['trashed'],

            // 'totalPosts'     => Post::count(),
            // 'totalPublished' => Post::published()->count(),
            // 'totalDraft'     => Post::draft()->count(),
            // 'totalTrashed'   => Post::onlyTrashed()->count(),
            'latestPosts'    => Post::latest()->take(5)->get(),
            'totalMessages'  => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),

            'perBulan' => Post::pluck('created_at')
            ->groupBy(fn ($tgl) => $tgl->format('Y-m'))
            ->map->count()
            ->sortKeysDesc()
            ->take(6),

            
        ]);
    }

    public function clearCache()
    {
        foreach (['dashboard.stats', 'api.categories', 'blog.categories', 'blog.technologies'] as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache portfolio dibersihkan.');
    }
}

