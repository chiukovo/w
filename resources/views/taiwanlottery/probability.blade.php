<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '威力彩、大樂透、今彩539 中獎機率完整表 | 頭獎機率與各獎項算法',
    'description' => '威力彩頭獎機率 1/22,085,448、大樂透 1/13,983,816、今彩539 1/575,757。完整列出三種彩券每個獎項的中獎機率、組合公式逐步算法與任一獎機率比較，買之前先看懂機率。',
    'keywords' => '威力彩中獎機率,大樂透中獎機率,今彩539中獎機率,頭獎機率,樂透機率算法,威力彩機率,大樂透機率,539機率',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-4xl mx-auto px-4">
        <article class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10 text-gray-800 leading-relaxed">
          <h1 class="text-3xl font-bold text-center mb-4 text-blue-700">威力彩、大樂透、今彩539 中獎機率完整表</h1>
          <p class="mb-6">買彩券之前，先把機率看清楚。這頁用組合公式逐步算出台灣三種主要樂透型彩券的頭獎機率與每個獎項的中獎機率，數字都可以自己驗算。先講結論：<strong>威力彩頭獎 1/22,085,448、大樂透頭獎 1/13,983,816、今彩539 頭獎 1/575,757</strong>；但「中任一獎」的機率反而是威力彩最高（約 1/8.5），因為它的小獎獎項最多。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">三種彩券機率總比較</h2>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr>
              <th class="border border-gray-200 px-3 py-2 text-left">彩券</th>
              <th class="border border-gray-200 px-3 py-2 text-left">選號方式</th>
              <th class="border border-gray-200 px-3 py-2 text-left">頭獎機率</th>
              <th class="border border-gray-200 px-3 py-2 text-left">中任一獎機率</th>
            </tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">威力彩</td><td class="border border-gray-200 px-3 py-2">第一區 38 選 6 ＋ 第二區 8 選 1</td><td class="border border-gray-200 px-3 py-2">1 / 22,085,448</td><td class="border border-gray-200 px-3 py-2">約 1 / 8.5</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">大樂透</td><td class="border border-gray-200 px-3 py-2">49 選 6（另開特別號）</td><td class="border border-gray-200 px-3 py-2">1 / 13,983,816</td><td class="border border-gray-200 px-3 py-2">約 1 / 32.3</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">今彩539</td><td class="border border-gray-200 px-3 py-2">39 選 5</td><td class="border border-gray-200 px-3 py-2">1 / 575,757</td><td class="border border-gray-200 px-3 py-2">約 1 / 8.8</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">想先免費試手氣，可以用本站的 <a class="text-blue-600 underline" href="/taiwanlottery">威力彩模擬器</a>、<a class="text-blue-600 underline" href="/taiwanlottery/lotto">大樂透模擬器</a> 與 <a class="text-blue-600 underline" href="/taiwanlottery/539">今彩539 模擬器</a> 模擬下注，感受一下機率的真實樣子。</p>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="4384181187" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">威力彩各獎項機率</h2>
          <p class="mb-3">算法：第一區 38 個號碼選 6 個，組合數 C(38,6) = 2,760,681；第二區 8 選 1。所以總組合 = 2,760,681 × 8 = <strong>22,085,448</strong>，頭獎必須全對，機率就是 1/22,085,448。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">獎項</th><th class="border border-gray-200 px-3 py-2 text-left">對中方式</th><th class="border border-gray-200 px-3 py-2 text-left">中獎機率（約）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">頭獎</td><td class="border border-gray-200 px-3 py-2">第一區 6 個全中 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 22,085,448</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">貳獎</td><td class="border border-gray-200 px-3 py-2">第一區 6 個全中、第二區未中</td><td class="border border-gray-200 px-3 py-2">1 / 3,155,064</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">參獎</td><td class="border border-gray-200 px-3 py-2">第一區中 5 個 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 115,028</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">肆獎</td><td class="border border-gray-200 px-3 py-2">第一區中 5 個</td><td class="border border-gray-200 px-3 py-2">1 / 16,433</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">伍獎</td><td class="border border-gray-200 px-3 py-2">第一區中 4 個 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 2,969</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">陸獎</td><td class="border border-gray-200 px-3 py-2">第一區中 4 個</td><td class="border border-gray-200 px-3 py-2">1 / 424</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">柒獎</td><td class="border border-gray-200 px-3 py-2">第一區中 3 個 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 223</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">捌獎</td><td class="border border-gray-200 px-3 py-2">第一區中 2 個 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 41</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">玖獎</td><td class="border border-gray-200 px-3 py-2">第一區中 3 個</td><td class="border border-gray-200 px-3 py-2">1 / 32</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">普獎</td><td class="border border-gray-200 px-3 py-2">第一區中 1 個 ＋ 第二區中</td><td class="border border-gray-200 px-3 py-2">1 / 18</td></tr>
            </tbody>
          </table>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">大樂透各獎項機率</h2>
          <p class="mb-3">算法：49 個號碼選 6 個，組合數 C(49,6) = <strong>13,983,816</strong>，這就是頭獎機率的分母。特別號是從剩下的 43 個號碼再開 1 個，所以貳獎（中 5 個＋特別號）等獎項要把特別號算進去。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">獎項</th><th class="border border-gray-200 px-3 py-2 text-left">對中方式</th><th class="border border-gray-200 px-3 py-2 text-left">中獎機率（約）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">頭獎</td><td class="border border-gray-200 px-3 py-2">6 個全中</td><td class="border border-gray-200 px-3 py-2">1 / 13,983,816</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">貳獎</td><td class="border border-gray-200 px-3 py-2">中 5 個 ＋ 特別號</td><td class="border border-gray-200 px-3 py-2">1 / 2,330,636</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">參獎</td><td class="border border-gray-200 px-3 py-2">中 5 個</td><td class="border border-gray-200 px-3 py-2">1 / 55,491</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">肆獎</td><td class="border border-gray-200 px-3 py-2">中 4 個 ＋ 特別號</td><td class="border border-gray-200 px-3 py-2">1 / 22,197</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">伍獎</td><td class="border border-gray-200 px-3 py-2">中 4 個</td><td class="border border-gray-200 px-3 py-2">1 / 1,083</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">陸獎</td><td class="border border-gray-200 px-3 py-2">中 3 個 ＋ 特別號</td><td class="border border-gray-200 px-3 py-2">1 / 812</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">柒獎</td><td class="border border-gray-200 px-3 py-2">中 2 個 ＋ 特別號</td><td class="border border-gray-200 px-3 py-2">1 / 81</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">普獎</td><td class="border border-gray-200 px-3 py-2">中 3 個</td><td class="border border-gray-200 px-3 py-2">1 / 61</td></tr>
            </tbody>
          </table>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">今彩539 各獎項機率</h2>
          <p class="mb-3">算法：39 個號碼選 5 個，組合數 C(39,5) = <strong>575,757</strong>。539 每天開獎、頭獎機率是三者最高，但獎金也最低。</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">獎項</th><th class="border border-gray-200 px-3 py-2 text-left">對中方式</th><th class="border border-gray-200 px-3 py-2 text-left">中獎機率（約）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">頭獎</td><td class="border border-gray-200 px-3 py-2">5 個全中</td><td class="border border-gray-200 px-3 py-2">1 / 575,757</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">貳獎</td><td class="border border-gray-200 px-3 py-2">中 4 個</td><td class="border border-gray-200 px-3 py-2">1 / 3,387</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">參獎</td><td class="border border-gray-200 px-3 py-2">中 3 個</td><td class="border border-gray-200 px-3 py-2">1 / 103</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">肆獎</td><td class="border border-gray-200 px-3 py-2">中 2 個</td><td class="border border-gray-200 px-3 py-2">1 / 10</td></tr>
            </tbody>
          </table>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">常見問題</h2>
          <h3 class="font-bold mt-4 mb-1">買很多注，頭獎機率會變高多少？</h3>
          <p class="mb-3">每一注是獨立的。以威力彩為例，買 100 注不同號碼，頭獎機率約從 0.0000045% 變成 0.00045%，還是非常低。注數翻倍，機率也只是等比例增加，不會因為「包牌」就改變每注的期望值。包幾個號碼是幾注、多少錢，可以用<a class="text-blue-600 underline" href="/taiwanlottery/wheeling">包牌計算器</a>試算；頭獎累積到多少才划算，可以用<a class="text-blue-600 underline" href="/taiwanlottery/expected-value">期望值計算器</a>算。</p>
          <h3 class="font-bold mt-4 mb-1">看冷熱號、拖牌或歷史開獎，能提高中獎機率嗎？</h3>
          <p class="mb-3">不能。每期開獎都是獨立事件，過去開過什麼號碼，不影響下一期的機率；每個號碼組合出現的機會完全相同。統計分析可以當娛樂參考，但不會改變上表的機率。</p>
          <h3 class="font-bold mt-4 mb-1">哪一種彩券最容易中獎？</h3>
          <p class="mb-3">只看頭獎，今彩539 最高（1/575,757）；看「中任一獎」，威力彩約 1/8.5、今彩539 約 1/8.8、大樂透約 1/32.3。但小獎獎金通常不高，中獎機率不等於回本機率。</p>
          <h3 class="font-bold mt-4 mb-1">機率這麼低，還值得買嗎？</h3>
          <p class="mb-3">把它當娛樂消費、設定自己能負擔的預算就好，不要當投資。想先體驗連續下注的結果，可以用本站的免費模擬器模擬，完全不用花錢。</p>

          <p class="mt-8 text-sm text-gray-500">本頁機率以組合公式計算（威力彩 C(38,6)×8、大樂透 C(49,6)、今彩539 C(39,5)），各獎項為約略值。彩券獎金與規則以台灣彩券官方公告為準；未滿 18 歲不得購買彩券，請理性投注。</p>
          @include('layouts.taiwanlottery.share')
        </article>
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      {"@type":"Question","name":"威力彩頭獎機率是多少？","acceptedAnswer":{"@type":"Answer","text":"威力彩第一區38選6、第二區8選1，總組合C(38,6)×8=22,085,448，頭獎機率為1/22,085,448。"}},
      {"@type":"Question","name":"大樂透頭獎機率是多少？","acceptedAnswer":{"@type":"Answer","text":"大樂透49選6，總組合C(49,6)=13,983,816，頭獎機率為1/13,983,816。"}},
      {"@type":"Question","name":"今彩539頭獎機率是多少？","acceptedAnswer":{"@type":"Answer","text":"今彩539是39選5，總組合C(39,5)=575,757，頭獎機率為1/575,757。"}},
      {"@type":"Question","name":"看冷熱號能提高中獎機率嗎？","acceptedAnswer":{"@type":"Answer","text":"不能。每期開獎都是獨立事件，過去的開獎號碼不影響下一期機率，每個號碼組合出現機會相同。"}}
    ]}
    </script>
  </body>
</html>
