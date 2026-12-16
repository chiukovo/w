<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => ($currentCategory ? $currentCategory . '攻略 | ' : '') . '彩券攻略文章 | 威力彩、大樂透、今彩539 模擬分析',
    'description' => $currentCategory
        ? '探索 ' . $currentCategory . ' 相關模擬下注、統計分析、投注建議，助你理性投注！'
        : '精選彩券相關文章，包含威力彩、大樂透、今彩539、雙贏彩的模擬下注、統計分析、玩法攻略，助你彩券投注更有依據！',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-7xl mx-auto px-4">
          <!-- 文章列表 -->
          <div class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10">
            <h1 class="text-3xl font-bold text-center mb-6 text-blue-700">🔥 {{ $currentCategory ? $currentCategory . '攻略文章' : '彩券攻略文章' }}</h1>
      
            <!-- 分類選單 -->
            <div class="flex flex-wrap justify-center gap-3 mb-8">
              <a href="/taiwanlottery/articles"
                class="px-4 py-2 rounded-full border {{ empty($currentCategory) ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }} hover:bg-blue-500 hover:text-white transition">
                全部
              </a>
              @foreach($categories as $cat)
                  <a href="/taiwanlottery/articles?category={{ urlencode($cat) }}"
                    class="px-4 py-2 rounded-full border {{ $currentCategory == $cat ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }} hover:bg-blue-500 hover:text-white transition">
                    {{ $cat }}
                  </a>
              @endforeach
            </div>
      
            <!-- 文章卡片 -->
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($articles['data'] as $article)
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 hover:shadow-md transition">
                    <a href="/taiwanlottery/articles/{{ $article['slug'] }}" class="block">
                        <h3 class="text-xl font-semibold mb-2 hover:text-blue-600 transition">{{ $article['title'] }}</h3>
                        <p class="text-sm text-gray-600 mb-3">
                          📌 分類：
                          <a href="/taiwanlottery/articles?category={{ urlencode($article['category']) }}" class="text-blue-600 hover:underline">{{ $article['category'] }}</a> | 模擬 / 建議
                        </p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($article['published_at'])->format('Y-m-d') }}</p>
                    </a>
                </div>
                @endforeach
            </div>

            <!-- 廣告 -->
            <div class="my-8">
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="ca-pub-2560043137442562"
                     data-ad-slot="4384181187"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>
                    (adsbygoogle = window.adsbygoogle || []).push({});
                </script>
            </div>
            
            @include('layouts.taiwanlottery.share')
            <!-- 分頁 -->
            <div class="mt-10 flex justify-center space-x-2">
              @foreach ($articles['links'] as $link)
                  @if ($link['url'])
                      <a href="{{ $link['url'] }}" class="px-3 py-1 rounded {{ $link['active'] ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                          {!! $link['label'] !!}
                      </a>
                  @endif
              @endforeach
            </div>
          </div>
          
          @include('layouts.taiwanlottery.footer')
      </div>
    
    </div>

    <script>
      const { createApp } = Vue;
      createApp({
        setup() {
          function switchGame(game) {
              if (game == '威力彩') {
                  location.href = '/taiwanlottery';
              } else if (game == '今彩539') {
                  location.href = '/taiwanlottery/539';
              } else if (game == '大樂透') {
                  location.href = '/taiwanlottery/lotto';
              }
          }
          return { switchGame };
        }
      }).mount('#app');
    </script>
      <script type="application/ld+json">
    {"@context":"https://schema.org","@graph":[{"@type":"CollectionPage","name":"彩券攻略文章","url":"https://94ichouo.com/taiwanlottery/articles","inLanguage":"zh-TW","description":"威力彩、大樂透、今彩539 模擬分析與中獎機率教育文章。"},{"@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"台灣彩券模擬器","item":"https://94ichouo.com/"},{"@type":"ListItem","position":2,"name":"彩券攻略文章","item":"https://94ichouo.com/taiwanlottery/articles"}]}]}
    </script>
</body>
</html>
