<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '威力彩、大樂透、今彩539 包牌計算器 | 包牌注數與金額試算表',
    'description' => '包牌要多少錢？威力彩包 8 個號碼 28 注 2,800 元、大樂透包 8 個 28 注 1,400 元、今彩539 包 8 個 56 注 2,800 元。線上試算包牌注數、總金額與頭獎機率，附完整包牌金額對照表。',
    'keywords' => '包牌計算器,威力彩包牌,大樂透包牌,今彩539包牌,包牌多少錢,包牌注數,包牌金額,樂透包牌算法',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-4xl mx-auto px-4">
        <article class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10 text-gray-800 leading-relaxed">
          <h1 class="text-3xl font-bold text-center mb-4 text-blue-700">彩券包牌計算器：注數與金額試算</h1>
          <p class="mb-6">「包牌」就是把你看好的號碼全部組合都買下來。包得越多，注數用組合數暴增：<strong>威力彩第一區包 8 個號碼＝28 注、2,800 元；包 10 個＝210 注、21,000 元；包 12 個＝924 注、92,400 元</strong>。下面可以直接試算，也可以對照完整表格。先講清楚：包牌只是把很多注一次買齊，每一注的中獎機率完全不變，不會因為包牌就「比較容易中」。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">線上試算</h2>
          <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 sm:p-6">
            <div class="grid sm:grid-cols-3 gap-4">
              <label class="block text-sm font-semibold text-gray-700">彩券
                <select id="wheelGame" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
                  <option value="power">威力彩（每注 100 元）</option>
                  <option value="lotto">大樂透（每注 50 元）</option>
                  <option value="539">今彩539（每注 50 元）</option>
                </select>
              </label>
              <label class="block text-sm font-semibold text-gray-700"><span id="wheelMainLabel">第一區包幾個號碼</span>
                <input id="wheelMain" type="number" min="6" max="38" value="8" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
              </label>
              <label id="wheelSecondWrap" class="block text-sm font-semibold text-gray-700">第二區包幾個號碼（1–8）
                <input id="wheelSecond" type="number" min="1" max="8" value="1" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
              </label>
            </div>
            <div id="wheelResult" class="mt-4 text-base sm:text-lg font-bold text-blue-800"></div>
            <p class="mt-2 text-sm text-gray-600">算法：注數＝組合數 C(包的號碼數, 每注選號數)，威力彩再乘第二區包的個數；金額＝注數 × 每注售價。</p>
          </div>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="4384181187" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">威力彩包牌金額表（第二區包 1 個）</h2>
          <p class="mb-3">威力彩第一區 38 選 6、第二區 8 選 1，每注 100 元。第一區包 a 個號碼，注數＝C(a,6)；第二區每多包 1 個，注數和金額就再乘上倍數（包滿 8 個就是 8 倍）。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">第一區包幾個</th><th class="border border-gray-200 px-3 py-2 text-left">注數 C(a,6)</th><th class="border border-gray-200 px-3 py-2 text-left">金額（元）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">7 個</td><td class="border border-gray-200 px-3 py-2">7 注</td><td class="border border-gray-200 px-3 py-2">700</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">8 個</td><td class="border border-gray-200 px-3 py-2">28 注</td><td class="border border-gray-200 px-3 py-2">2,800</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">9 個</td><td class="border border-gray-200 px-3 py-2">84 注</td><td class="border border-gray-200 px-3 py-2">8,400</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">10 個</td><td class="border border-gray-200 px-3 py-2">210 注</td><td class="border border-gray-200 px-3 py-2">21,000</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">11 個</td><td class="border border-gray-200 px-3 py-2">462 注</td><td class="border border-gray-200 px-3 py-2">46,200</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">12 個</td><td class="border border-gray-200 px-3 py-2">924 注</td><td class="border border-gray-200 px-3 py-2">92,400</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">13 個</td><td class="border border-gray-200 px-3 py-2">1,716 注</td><td class="border border-gray-200 px-3 py-2">171,600</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">14 個</td><td class="border border-gray-200 px-3 py-2">3,003 注</td><td class="border border-gray-200 px-3 py-2">300,300</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">例：第一區包 8 個、第二區包 8 個全包，注數＝28 × 8＝224 注，金額 22,400 元。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">大樂透包牌金額表</h2>
          <p class="mb-3">大樂透 49 選 6（另開特別號），每注 50 元。包 a 個號碼，注數＝C(a,6)。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">包幾個號碼</th><th class="border border-gray-200 px-3 py-2 text-left">注數 C(a,6)</th><th class="border border-gray-200 px-3 py-2 text-left">金額（元）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">7 個</td><td class="border border-gray-200 px-3 py-2">7 注</td><td class="border border-gray-200 px-3 py-2">350</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">8 個</td><td class="border border-gray-200 px-3 py-2">28 注</td><td class="border border-gray-200 px-3 py-2">1,400</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">9 個</td><td class="border border-gray-200 px-3 py-2">84 注</td><td class="border border-gray-200 px-3 py-2">4,200</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">10 個</td><td class="border border-gray-200 px-3 py-2">210 注</td><td class="border border-gray-200 px-3 py-2">10,500</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">11 個</td><td class="border border-gray-200 px-3 py-2">462 注</td><td class="border border-gray-200 px-3 py-2">23,100</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">12 個</td><td class="border border-gray-200 px-3 py-2">924 注</td><td class="border border-gray-200 px-3 py-2">46,200</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">13 個</td><td class="border border-gray-200 px-3 py-2">1,716 注</td><td class="border border-gray-200 px-3 py-2">85,800</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">14 個</td><td class="border border-gray-200 px-3 py-2">3,003 注</td><td class="border border-gray-200 px-3 py-2">150,150</td></tr>
            </tbody>
          </table>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">今彩539 包牌金額表</h2>
          <p class="mb-3">今彩539 是 39 選 5，每注 50 元。包 a 個號碼，注數＝C(a,5)，注數漲得比 6 選的彩券更快。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">包幾個號碼</th><th class="border border-gray-200 px-3 py-2 text-left">注數 C(a,5)</th><th class="border border-gray-200 px-3 py-2 text-left">金額（元）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">6 個</td><td class="border border-gray-200 px-3 py-2">6 注</td><td class="border border-gray-200 px-3 py-2">300</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">7 個</td><td class="border border-gray-200 px-3 py-2">21 注</td><td class="border border-gray-200 px-3 py-2">1,050</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">8 個</td><td class="border border-gray-200 px-3 py-2">56 注</td><td class="border border-gray-200 px-3 py-2">2,800</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">9 個</td><td class="border border-gray-200 px-3 py-2">126 注</td><td class="border border-gray-200 px-3 py-2">6,300</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">10 個</td><td class="border border-gray-200 px-3 py-2">252 注</td><td class="border border-gray-200 px-3 py-2">12,600</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">11 個</td><td class="border border-gray-200 px-3 py-2">462 注</td><td class="border border-gray-200 px-3 py-2">23,100</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">12 個</td><td class="border border-gray-200 px-3 py-2">792 注</td><td class="border border-gray-200 px-3 py-2">39,600</td></tr>
            </tbody>
          </table>
          </div>

          <!-- AdSense 文章內廣告 -->
          <div class="my-6">
            <ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article" data-ad-format="fluid" data-ad-client="ca-pub-2560043137442562" data-ad-slot="5054429360"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">常見問題</h2>
          <h3 class="font-bold mt-4 mb-1">包牌會提高中獎機率嗎？</h3>
          <p class="mb-3">買的注數變多，中獎機會等比例變多，但每一注的機率和期望值完全不變。威力彩包 8 個號碼買 28 注，頭獎機率約 28/22,085,448，還是約 79 萬分之 1。包牌的本質是「一次買很多注」，不是提高勝率的技巧。各獎項機率可看<a class="text-blue-600 underline" href="/taiwanlottery/probability">中獎機率完整表</a>。</p>
          <h3 class="font-bold mt-4 mb-1">全部號碼都包（全包）要多少錢？</h3>
          <p class="mb-3">威力彩全包是 22,085,448 注、約 22 億 854 萬元；大樂透全包 13,983,816 注、約 6 億 9,919 萬元；今彩539 全包 575,757 注、約 2,879 萬元。全包數學上保證中頭獎，但獎金可能被多人均分、還要扣稅，金額遠大於多數期別的頭獎，所以這只是有趣的數學，不是可行的買法。</p>
          <h3 class="font-bold mt-4 mb-1">包牌和自己一注一注買，有差別嗎？</h3>
          <p class="mb-3">沒有。只要號碼組合相同，包牌買的每一注和自己逐注買的完全一樣，差別只在投注站幫你把所有組合一次印出來，省得自己列。</p>
          <h3 class="font-bold mt-4 mb-1">想先免費試包牌的感覺？</h3>
          <p class="mb-3">用本站的 <a class="text-blue-600 underline" href="/taiwanlottery">威力彩模擬器</a>、<a class="text-blue-600 underline" href="/taiwanlottery/lotto">大樂透模擬器</a> 與 <a class="text-blue-600 underline" href="/taiwanlottery/539">今彩539 模擬器</a> 設定注數模擬下注，看看買幾百注實際會中多少，完全不用花錢。</p>

          <p class="mt-8 text-sm text-gray-500">本頁注數以組合公式計算（威力彩 C(a,6)×第二區個數、大樂透 C(a,6)、今彩539 C(a,5)），每注售價威力彩 100 元、大樂透與今彩539 各 50 元。彩券規則與售價以台灣彩券官方公告為準；未滿 18 歲不得購買彩券，請理性投注。</p>
          @include('layouts.taiwanlottery.share')
        </article>
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>
    <script>
      (function () {
        var games = {
          power: { name: '威力彩', pick: 6, pool: 38, price: 100, total: 22085448, second: true, label: '第一區包幾個號碼' },
          lotto: { name: '大樂透', pick: 6, pool: 49, price: 50, total: 13983816, second: false, label: '包幾個號碼' },
          '539': { name: '今彩539', pick: 5, pool: 39, price: 50, total: 575757, second: false, label: '包幾個號碼' }
        };
        function comb(n, k) {
          if (k < 0 || k > n) return 0;
          k = Math.min(k, n - k);
          var r = 1;
          for (var i = 0; i < k; i++) r = r * (n - i) / (i + 1);
          return Math.round(r);
        }
        function fmt(x) { return x.toLocaleString('zh-TW'); }
        function update() {
          var g = games[document.getElementById('wheelGame').value];
          var mainEl = document.getElementById('wheelMain');
          var secondEl = document.getElementById('wheelSecond');
          document.getElementById('wheelMainLabel').textContent = g.label;
          document.getElementById('wheelSecondWrap').style.display = g.second ? '' : 'none';
          mainEl.min = g.pick; mainEl.max = g.pool;
          var a = Math.max(g.pick, Math.min(g.pool, parseInt(mainEl.value, 10) || g.pick));
          var b = g.second ? Math.max(1, Math.min(8, parseInt(secondEl.value, 10) || 1)) : 1;
          var bets = comb(a, g.pick) * b;
          var cost = bets * g.price;
          var oneIn = Math.round(g.total / bets);
          document.getElementById('wheelResult').textContent =
            g.name + '包 ' + a + ' 個號碼' + (g.second ? '、第二區包 ' + b + ' 個' : '') +
            '：共 ' + fmt(bets) + ' 注，金額 ' + fmt(cost) + ' 元，頭獎機率約 1 / ' + fmt(oneIn);
        }
        ['wheelGame', 'wheelMain', 'wheelSecond'].forEach(function (id) {
          document.getElementById(id).addEventListener('input', update);
          document.getElementById(id).addEventListener('change', update);
        });
        update();
      })();
    </script>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      {"@type":"Question","name":"威力彩包8個號碼要多少錢？","acceptedAnswer":{"@type":"Answer","text":"威力彩第一區包8個號碼、第二區包1個，注數C(8,6)=28注，每注100元，共2,800元。"}},
      {"@type":"Question","name":"大樂透包8個號碼要多少錢？","acceptedAnswer":{"@type":"Answer","text":"大樂透包8個號碼，注數C(8,6)=28注，每注50元，共1,400元。"}},
      {"@type":"Question","name":"今彩539包8個號碼要多少錢？","acceptedAnswer":{"@type":"Answer","text":"今彩539包8個號碼，注數C(8,5)=56注，每注50元，共2,800元。"}},
      {"@type":"Question","name":"包牌會提高中獎機率嗎？","acceptedAnswer":{"@type":"Answer","text":"注數變多，中獎機會等比例變多，但每一注的機率與期望值不變，包牌只是把很多注一次買齊。"}}
    ]}
    </script>
  </body>
</html>
