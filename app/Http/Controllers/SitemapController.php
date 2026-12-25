<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\URL;
use App\Models\Article;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect([
            ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/539'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/lotto'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/probability'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/wheeling'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/expected-value'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/spring-festival-2027'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/compare'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/prize-tax'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/taiwanlottery/articles'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/rolovec'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/lineage'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ['loc' => url('/lineage/rank'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
        ]);
    
        // Only recent articles: 2,100+ auto-generated old news posts waste
        // crawl budget and dilute the core simulator/probability pages.
        // Old articles stay reachable via the article list, just not in sitemap.
        $articles = Article::where("created_at", ">=", now()->subDays(90))
            ->orderByDesc("created_at")
            ->limit(300)
            ->get();
        foreach ($articles as $article) {
            $urls->push([
                'loc' => url('/taiwanlottery/articles/' . $article->slug),
                'lastmod' => optional($article->updated_at)->toAtomString() ?? now()->toAtomString(),
                'priority' => '0.6'
            ]);
        }
    
        $xml = view('sitemap.xml', ['urls' => $urls])->render();
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
