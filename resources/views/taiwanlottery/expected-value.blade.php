<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '威力彩、大樂透期望值計算器 | 頭獎累積到多少才划算？',
    'description' => '頭獎累積到幾億才值得買？只算頭獎時，威力彩每注期望值要頭獎達約22.09億元才等於100元票價，大樂透約6.99億元。線上試算每注期望值、回報率與損益兩平頭獎金額。',
    'keywords' => '樂透期望值,威力彩期望值,大樂透期望值,頭獎累積多少才划算,期望值計算器,彩券回報率,損益兩平',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-4xl mx-auto px-4">
        <article class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10 text-gray-800 leading-relaxed">
          <h1 class="text-3xl font-bold text-center mb-4 text-blue-700">樂透期望值計算器：頭獎累積到多少才划算？</h1>
          <p class="mb-6">頭獎連槓累積到好幾億時，很多人會問「現在買是不是比較划算？」用期望值算就很清楚：<strong>只算頭獎、不計其他獎項時，威力彩頭獎要累積到約 22.09 億元，每注期望值才等於 100 元票價；大樂透要約 6.99 億元，每注期望值才等於 50 元票價。</strong>頭獎 5 億元時，威力彩每注頭獎期望值約 22.64 元（票價的 22.6%）；頭獎 10 億元時約 45.28 元（45.3%）。下面可以直接試算你看到的頭獎金額。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">線上試算</h2>
          <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 sm:p-6">
            <div class="grid sm:grid-cols-3 gap-4">
              <label class="block text-sm font-semibold text-gray-700">彩券
                <select id="evGame" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
                  <option value="power">威力彩（每注 100 元）</option>
                  <option value="lotto">大樂透（每注 50 元）</option>
                  <option value="539">今彩539（每注 50 元）</option>
                </select>
              </label>
              <label class="block text-sm font-semibold text-gray-700">頭獎金額（億元）
                <input id="evJackpot" type="number" min="0" step="0.1" value="5" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
              </label>
              <label class="block text-sm font-semibold text-gray-700">買幾注
                <input id="evBets" type="number" min="1" max="1000000" value="1" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
              </label>
            </div>
            <div id="evResult" class="mt-4 text-base sm:text-lg font-bold text-blue-800"></div>
            <p class="mt-2 text-sm text-gray-600">算法：每注頭獎期望值＝頭獎金額 ÷ 總組合數（威力彩 22,085,448、大樂透 13,983,816、今彩539 575,757）。本試算只算頭獎，不含貳獎以下獎項，也不含多人均分與扣稅，所以實際期望值會比這裡高一些，但頭獎金額門檻的量級不變。</p>
          </div>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="4384181187" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">損益兩平門檻：頭獎要累積到多少？</h2>
          <p class="mb-3">損益兩平的算法很簡單：頭獎金額＝票價 × 總組合數。這也正是「把所有號碼全包」的總成本——全包保證中頭獎，但要先花掉這個金額。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">彩券</th><th class="border border-gray-200 px-3 py-2 text-left">總組合數（頭獎機率分母）</th><th class="border border-gray-200 px-3 py-2 text-left">每注售價</th><th class="border border-gray-200 px-3 py-2 text-left">只算頭獎的損益兩平頭獎金額</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">威力彩</td><td class="border border-gray-200 px-3 py-2">22,085,448</td><td class="border border-gray-200 px-3 py-2">100 元</td><td class="border border-gray-200 px-3 py-2">約 22.09 億元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">大樂透</td><td class="border border-gray-200 px-3 py-2">13,983,816</td><td class="border border-gray-200 px-3 py-2">50 元</td><td class="border border-gray-200 px-3 py-2">約 6.99 億元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">今彩539</td><td class="border border-gray-200 px-3 py-2">575,757</td><td class="border border-gray-200 px-3 py-2">50 元</td><td class="border border-gray-200 px-3 py-2">約 2,879 萬元</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">注意：這是「只算頭獎、且頭獎由你獨得、未扣稅」的門檻。加上其他獎項的期望值，真正損益兩平的頭獎金額會低一些；但頭獎若多人均分或扣稅後，門檻又會拉高。兩個方向互相抵銷一部分，量級仍以億元計。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">威力彩：頭獎金額與每注期望值對照表</h2>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">頭獎金額</th><th class="border border-gray-200 px-3 py-2 text-left">每注頭獎期望值</th><th class="border border-gray-200 px-3 py-2 text-left">占票價（100 元）比例</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">2,000 萬元</td><td class="border border-gray-200 px-3 py-2">0.91 元</td><td class="border border-gray-200 px-3 py-2">0.9%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">1 億元</td><td class="border border-gray-200 px-3 py-2">4.53 元</td><td class="border border-gray-200 px-3 py-2">4.5%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">2 億元</td><td class="border border-gray-200 px-3 py-2">9.06 元</td><td class="border border-gray-200 px-3 py-2">9.1%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">3 億元</td><td class="border border-gray-200 px-3 py-2">13.58 元</td><td class="border border-gray-200 px-3 py-2">13.6%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">5 億元</td><td class="border border-gray-200 px-3 py-2">22.64 元</td><td class="border border-gray-200 px-3 py-2">22.6%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">10 億元</td><td class="border border-gray-200 px-3 py-2">45.28 元</td><td class="border border-gray-200 px-3 py-2">45.3%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">20 億元</td><td class="border border-gray-200 px-3 py-2">90.56 元</td><td class="border border-gray-200 px-3 py-2">90.6%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">約 22.09 億元</td><td class="border border-gray-200 px-3 py-2">100 元</td><td class="border border-gray-200 px-3 py-2">100%（損益兩平）</td></tr>
            </tbody>
          </table>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">大樂透：頭獎金額與每注期望值對照表</h2>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">頭獎金額</th><th class="border border-gray-200 px-3 py-2 text-left">每注頭獎期望值</th><th class="border border-gray-200 px-3 py-2 text-left">占票價（50 元）比例</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">1,000 萬元</td><td class="border border-gray-200 px-3 py-2">0.72 元</td><td class="border border-gray-200 px-3 py-2">1.4%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">5,000 萬元</td><td class="border border-gray-200 px-3 py-2">3.58 元</td><td class="border border-gray-200 px-3 py-2">7.2%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">1 億元</td><td class="border border-gray-200 px-3 py-2">7.15 元</td><td class="border border-gray-200 px-3 py-2">14.3%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">2 億元</td><td class="border border-gray-200 px-3 py-2">14.30 元</td><td class="border border-gray-200 px-3 py-2">28.6%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">3 億元</td><td class="border border-gray-200 px-3 py-2">21.45 元</td><td class="border border-gray-200 px-3 py-2">42.9%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">5 億元</td><td class="border border-gray-200 px-3 py-2">35.76 元</td><td class="border border-gray-200 px-3 py-2">71.5%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">約 6.99 億元</td><td class="border border-gray-200 px-3 py-2">50 元</td><td class="border border-gray-200 px-3 py-2">100%（損益兩平）</td></tr>
            </tbody>
          </table>
          </div>

          <!-- AdSense 文章內廣告 -->
          <div class="my-6">
            <ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article" data-ad-format="fluid" data-ad-client="ca-pub-2560043137442562" data-ad-slot="5054429360"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">期望值怎麼讀？三個常見誤解</h2>
          <h3 class="font-bold mt-4 mb-1">期望值 22 元，是不是買 100 元平均拿回 22 元？</h3>
          <p class="mb-3">長期平均是這樣沒錯（只算頭獎時），但「平均」要買非常多注才會接近。單買一注的結果幾乎永遠是 0 元，極少數情況是整個頭獎——期望值描述的是長期平均，不是這一注的可能結果。</p>
          <h3 class="font-bold mt-4 mb-1">頭獎累積越高，買越多注越划算嗎？</h3>
          <p class="mb-3">每注期望值相同，買 N 注就是 N 倍的期望值、也花 N 倍的錢，回報率不變。注數只影響中獎機會的總量，不改變划不划算。包牌注數與金額可以用<a class="text-blue-600 underline" href="/taiwanlottery/wheeling">包牌計算器</a>試算，各獎項機率看<a class="text-blue-600 underline" href="/taiwanlottery/probability">中獎機率完整表</a>。</p>
          <h3 class="font-bold mt-4 mb-1">為什麼實際期望值比這頁算的高？</h3>
          <p class="mb-3">因為這頁只算頭獎。貳獎以下的小獎也有期望值，加上之後每注總期望值會高一些；但小獎金額相對頭獎小很多，在頭獎累積數億元時，總期望值主要還是由頭獎決定。反過來，頭獎若被多人均分、或扣稅後實領變少，頭獎部分的期望值也會縮水。</p>
          <h3 class="font-bold mt-4 mb-1">想先免費體驗期望值的感覺？</h3>
          <p class="mb-3">用本站的 <a class="text-blue-600 underline" href="/taiwanlottery">威力彩模擬器</a>、<a class="text-blue-600 underline" href="/taiwanlottery/lotto">大樂透模擬器</a> 與 <a class="text-blue-600 underline" href="/taiwanlottery/539">今彩539 模擬器</a> 模擬買幾千注，看看總花費和總獎金的差距，完全不用花錢。</p>

          <p class="mt-8 text-sm text-gray-500">本頁期望值以組合公式計算（威力彩 C(38,6)×8＝22,085,448、大樂透 C(49,6)＝13,983,816、今彩539 C(39,5)＝575,757），每注售價威力彩 100 元、大樂透與今彩539 各 50 元，只計頭獎且假設獨得未扣稅。彩券獎金與規則以台灣彩券官方公告為準；未滿 18 歲不得購買彩券，請理性投注，把彩券當娛樂消費而非投資。</p>
          @include('layouts.taiwanlottery.share')
        </article>
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>
    <script>
      (function () {
        var games = {
          power: { name: '威力彩', price: 100, total: 22085448 },
          lotto: { name: '大樂透', price: 50, total: 13983816 },
          '539': { name: '今彩539', price: 50, total: 575757 }
        };
        function fmt(x) { return x.toLocaleString('zh-TW', { maximumFractionDigits: 2 }); }
        function update() {
          var g = games[document.getElementById('evGame').value];
          var jackpot = Math.max(0, parseFloat(document.getElementById('evJackpot').value) || 0) * 100000000;
          var bets = Math.max(1, Math.min(1000000, parseInt(document.getElementById('evBets').value, 10) || 1));
          var ev = jackpot / g.total;
          var pct = ev / g.price * 100;
          var breakeven = g.price * g.total / 100000000;
          document.getElementById('evResult').textContent =
            g.name + '頭獎 ' + fmt(jackpot / 100000000) + ' 億元時：每注頭獎期望值約 ' + fmt(ev) + ' 元（票價的 ' + fmt(pct) + '%）；買 ' + fmt(bets) + ' 注花 ' + fmt(bets * g.price) + ' 元，頭獎期望值合計約 ' + fmt(ev * bets) + ' 元。只算頭獎的損益兩平門檻約 ' + fmt(breakeven) + ' 億元。';
        }
        ['evGame', 'evJackpot', 'evBets'].forEach(function (id) {
          document.getElementById(id).addEventListener('input', update);
          document.getElementById(id).addEventListener('change', update);
        });
        update();
      })();
    </script>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      {"@type":"Question","name":"威力彩頭獎累積到多少才划算？","acceptedAnswer":{"@type":"Answer","text":"只算頭獎時，威力彩頭獎要累積到約22.09億元（100元×22,085,448種組合），每注期望值才等於100元票價。頭獎5億元時每注頭獎期望值約22.64元。"}},
      {"@type":"Question","name":"大樂透頭獎累積到多少才划算？","acceptedAnswer":{"@type":"Answer","text":"只算頭獎時，大樂透頭獎要累積到約6.99億元（50元×13,983,816種組合），每注期望值才等於50元票價。頭獎1億元時每注頭獎期望值約7.15元。"}},
      {"@type":"Question","name":"樂透期望值怎麼算？","acceptedAnswer":{"@type":"Answer","text":"每注頭獎期望值＝頭獎金額÷總組合數。威力彩總組合22,085,448、大樂透13,983,816、今彩539為575,757。本頁只算頭獎，不含其他獎項、均分與扣稅。"}}
    ]}
    </script>
  </body>
</html>
