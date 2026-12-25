<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use App\Models\Article;
use App\Models\Bets;
use Carbon\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Request, Storage, Response, Hash, Auth, DB;

class TaiwanlotteryController extends Controller
{
    public function home()
    {
        return view('taiwanlottery/home');
    }

    public function index()
    {
        return view('taiwanlottery/index');
    }

    public function lotto()
    {
        return view('taiwanlottery/lotto');
    }

    public function fivethreenine()
    {
        return view('taiwanlottery/539');
    }

    public function probability()
    {
        return view('taiwanlottery/probability');
    }

    public function wheeling()
    {
        return view('taiwanlottery/wheeling');
    }

    public function expectedValue()
    {
        return view('taiwanlottery/expected-value');
    }

    public function springFestival2027()
    {
        return view('taiwanlottery/spring-festival-2027');
    }

    public function compare()
    {
        return view('taiwanlottery/compare');
    }

    public function prizeTax()
    {
        return view('taiwanlottery/prize-tax');
    }

    public function articlesList()
    {
        $page = Request::get('page', 1);
        $category = Request::get('category'); // 抓取篩選參數
    
        // 取出不重複的分類
        $categories = Article::select('category')->distinct()->pluck('category')->toArray();
    
        // 如果有分類篩選，就加 where
        $query = Article::orderBy('published_at', 'desc');
        if ($category) {
            $query->where('category', $category);
        }
    
        $articles = $query->paginate(10)->toArray();
    
        return view('taiwanlottery/articles', [
            'articles' => $articles,
            'categories' => $categories,
            'currentCategory' => $category
        ]);
    }
    

    public function articlesDetail($slug)
    {
        $article = Article::where('slug', $slug)->first();
        if (!$article) {
            $article = Article::inRandomOrder()->first()->toArray();
        } else {
            $article = $article->toArray();
        }
    
        $relatedArticles = Article::where('category', $article['category'])
            ->where('id', '!=', $article['id'])
            ->inRandomOrder()
            ->limit(4)
            ->get();
    
        return view('taiwanlottery/articleDetail', [
            'article' => $article,
            'relatedArticles' => $relatedArticles
        ]);
    }
    
    public function bets($type)
    {
        $betCount = request()->input('betCount');
        $userId = auth()->user()->id ?? 0;
        $ip = getClientIp();
        $key = 'bets:' . $ip;

        //不可超過 5000 注
        if ($betCount > 5000) {
            return response()->json(['error' => '下注數量超過5000'], 429);
        }

        if (!RateLimiter::remaining($key, 1)) {
            return response()->json(['error' => '每 3 秒僅能下注一次，請稍後再試'], 429);
        }
    
        // 記錄這次請求，3秒過期
        RateLimiter::hit($key, 3);
        $typeName = '';
        $price = 0;
        
        // 依據 type 決定開獎規則
        switch ($type) {
            case 'power': // 威力彩
                $typeName = '威力彩';
                $mainRange = range(1, 38);
                $mainCount = 6;
                $price = 100;
                $secondaryRange = range(1, 8);
                $hasSecondary = true;
                break;
            case 'lotto': // 大樂透
                $typeName = '大樂透';
                $mainRange = range(1, 49);
                $secondaryRange = range(1, 49);
                $mainCount = 6;
                $price = 50;
                $hasSecondary = true;
                break;
            case '539': // 今彩539
                $typeName = '今彩539';
                $mainRange = range(1, 39);
                $mainCount = 5;
                $price = 50;
                $hasSecondary = false;
                break;
            default:
                return response()->json(['error' => '無效的遊戲類型'], 400);
        }
    
        $mainNumbers = request()->input('mainNumbers');
        $secondaryNumber = $hasSecondary ? request()->input('secondaryNumber') : null;
        
        // 安全性檢查 (簡單檢查)
        if (count($mainNumbers) !== $mainCount || (array_diff($mainNumbers, $mainRange))) {
            return response()->json(['error' => '開獎號碼不正確'], 400);
        }
        if ($hasSecondary && !in_array($secondaryNumber, $secondaryRange)) {
            return response()->json(['error' => '第二區號碼不正確'], 400);
        }
    
        $totalWinnings = 0;
        $prizeCount = [];
        $winningHistory = [];
        $history = [];
    
        for ($i = 0; $i < $betCount; $i++) {
            $ticket = collect($mainRange)->random($mainCount)->sort()->values()->toArray();
            $secondary = $hasSecondary ? rand(min($secondaryRange), max($secondaryRange)) : null;
    
            [$prizeName, $amount] = $this->calculatePrize($type, $ticket, $secondary, $mainNumbers, $secondaryNumber);
            $totalWinnings += $amount;
            $prizeCount[$prizeName] = ($prizeCount[$prizeName] ?? 0) + 1;
    
            $entry = [
                'id' => $i + 1,
                'numbers' => $ticket,
                'secondary' => $secondary,
                'prize' => $amount,
                'prizeName' => $prizeName
            ];
    
            if ($amount > 0) {
                $winningHistory[] = $entry;
            }

            $text = "第 " . ($i + 1) . " 注: " . implode(', ', $ticket);
            if ($hasSecondary) {
                $text .= " + {$secondary}";
            }
            $history[] = ['id' => $i + 1, 'text' => $text];
        }
    
        if ($userId) {
            $today = Carbon::now()->toDateString();
        
            $bet = Bets::firstOrNew([
                'user_id' => $userId,
                'game' => $typeName,
                'stat_date' => $today,
            ]);
        
            // 累加統計數值
            $bet->bet_count   = ($bet->bet_count ?? 0) + $betCount;
            $bet->total_cost  = ($bet->total_cost ?? 0) + ($betCount * $price);
            $bet->total_win   = ($bet->total_win ?? 0) + $totalWinnings;
            $bet->net_profit  = $bet->total_win - $bet->total_cost;
        
            $bet->save();
        }
    
        return response()->json([
            'mainNumbers' => $mainNumbers,
            'secondaryNumber' => $secondaryNumber,
            'totalWinnings' => $totalWinnings,
            'prizeCount' => $prizeCount,
            'totalCost' => $betCount * $price,
            'netProfit' => $totalWinnings - ($betCount * $price),
            'winningHistory' => $winningHistory,
            'history' => $history,
            'totalBets' => $betCount,
        ]);
    }
    
    
    public function rankings()
    {
        $userId = auth()->id(); // 可能為 null
        $game = request()->input('game') ?? '威力彩'; // 可選參數

        $rankings = Bets::getNetProfitRanking($game, 10, $userId);
    
        return response()->json($rankings);
    }
    

    private function calculatePrize($type, $ticket, $secondary, $mainNumbers, $secondaryNumber)
    {
        $match = count(array_intersect($ticket, $mainNumbers));
        $secMatch = $secondary === $secondaryNumber;
    
        // 威力彩獎項
        if ($type === 'power') {
            if ($match === 6 && $secMatch) return ['頭獎', 1000000000];
            if ($match === 6) return ['貳獎', 2000000];
            if ($match === 5 && $secMatch) return ['參獎', 150000];
            if ($match === 5) return ['肆獎', 20000];
            if ($match === 4 && $secMatch) return ['伍獎', 4000];
            if ($match === 4) return ['陸獎', 800];
            if ($match === 3 && $secMatch) return ['柒獎', 400];
            if ($match === 2 && $secMatch) return ['捌獎', 200];
            if ($match === 3) return ['玖獎', 100];
            if ($match === 1 && $secMatch) return ['普獎', 100];
            return ['未中獎', 0];
        }
    
        // 大樂透獎項 (含特別號)
        if ($type === 'lotto') {
            if ($match === 6) return ['頭獎', 80000000];
            if ($match === 5 && $secMatch) return ['貳獎', 1000000];
            if ($match === 5) return ['參獎', 50000];
            if ($match === 4 && $secMatch) return ['肆獎', 5000];
            if ($match === 4) return ['伍獎', 2000];
            if ($match === 3 && $secMatch) return ['陸獎', 1000];
            if ($match === 2 && $secMatch) return ['柒獎', 400];
            if ($match === 3) return ['普獎', 400];
            return ['未中獎', 0];
        }

        if ($type === '539') {
            if ($match === 5) return ['頭獎', 8000000];
            if ($match === 4) return ['貳獎', 2000];
            if ($match === 3) return ['參獎', 300];
            if ($match === 2) return ['肆獎', 50];
            return ['未中獎', 0];
        }
    
        return ['未中獎', 0];
    }
}