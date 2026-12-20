<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '威力彩 vs 大樂透 vs 今彩539 哪個好中？同樣花100元機率比較',
    'description' => '同樣花100元：威力彩頭獎機率1/22,085,448、任一獎11.78%；大樂透買2注頭獎約1/699萬、任一獎6.09%；今彩539買2注頭獎約1/28.8萬、任一獎21.50%。用組合公式完整比較三款彩券哪個好中。',
    'keywords' => '威力彩大樂透哪個好中,大樂透威力彩比較,今彩539中獎率,彩券哪個好中,總中獎率,威力彩中獎率,大樂透中獎率',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-4xl mx-auto px-4">
        <article class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10 text-gray-800 leading-relaxed">
          <h1 class="text-3xl font-bold text-center mb-4 text-blue-700">威力彩 vs 大樂透 vs 今彩539：哪個好中？</h1>
          <p class="mb-6">結論先講：<strong>想中頭獎，今彩539 最容易（但頭獎固定 800 萬元）；想常中小獎，同樣花 100 元也是今彩539 任一獎機率最高（約 21.50%）；威力彩任一獎機率 11.78% 居中，但頭獎最難中；大樂透任一獎機率最低（花 100 元買 2 注約 6.09%），不過只要中獎，最少也有 400 元。</strong>下面全部用組合公式算給你看，不靠感覺。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">同樣花 100 元，三款彩券直接對照</h2>
          <p class="mb-3">威力彩每注 100 元，大樂透與今彩539 每注 50 元，所以公平比較要把後兩者算成買 2 注：</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">花 100 元</th><th class="border border-gray-200 px-3 py-2 text-left">威力彩 1 注</th><th class="border border-gray-200 px-3 py-2 text-left">大樂透 2 注</th><th class="border border-gray-200 px-3 py-2 text-left">今彩539 2 注</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">頭獎機率</td><td class="border border-gray-200 px-3 py-2">1 / 22,085,448</td><td class="border border-gray-200 px-3 py-2">約 1 / 6,991,908</td><td class="border border-gray-200 px-3 py-2">約 1 / 287,879</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">任一獎機率（至少中一個獎）</td><td class="border border-gray-200 px-3 py-2">11.78%</td><td class="border border-gray-200 px-3 py-2">6.09%</td><td class="border border-gray-200 px-3 py-2">21.50%</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">中獎金額大於花費的機率</td><td class="border border-gray-200 px-3 py-2">3.17%（中 200 元以上）</td><td class="border border-gray-200 px-3 py-2">6.09%（最少中 400 元）</td><td class="border border-gray-200 px-3 py-2">約 1.99%（中 300 元以上）</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">最小獎金</td><td class="border border-gray-200 px-3 py-2">100 元（普獎／玖獎）</td><td class="border border-gray-200 px-3 py-2">400 元（普獎／柒獎）</td><td class="border border-gray-200 px-3 py-2">50 元（肆獎）</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">頭獎金額</td><td class="border border-gray-200 px-3 py-2">累積制，保證 2 億元起</td><td class="border border-gray-200 px-3 py-2">累積制，保證 1 億元起</td><td class="border border-gray-200 px-3 py-2">固定 800 萬元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">開獎日</td><td class="border border-gray-200 px-3 py-2">週一、週四</td><td class="border border-gray-200 px-3 py-2">週二、週五</td><td class="border border-gray-200 px-3 py-2">週一至週六</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">任一獎機率算法：先算單注總中獎率（威力彩 11.78%、大樂透 3.10%、今彩539 11.40%），買 2 注至少中一注＝1－(1－單注中獎率)²。今彩539「中獎大於花費」只算中 3 碼（300 元）以上，肆獎 50 元剛好回本不算賺；威力彩普獎與玖獎 100 元也是回本。</p>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="4384181187" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">為什麼大樂透最難中小獎？</h2>
          <p class="mb-3">因為大樂透沒有「安慰獎」設計。威力彩只要第二區對中、第一區中 1 個號碼就有普獎 100 元，這一個獎項就占了全部中獎組合的四成以上；今彩539 中 2 碼就有 50 元。反觀大樂透最容易的獎項是普獎（中 3 碼）與柒獎（中 2 碼＋特別號），單注機率只有約 1/61 與 1/81，所以總中獎率只有 3.10%，大約買 32 注才中一次——但中了最少 400 元，是票價的 8 倍。</p>
          <p class="mb-3">換句話說，三款彩券的性格完全不同：<strong>今彩539 是「常中、小獎、頭獎固定」；威力彩是「常中、獎金階梯多、頭獎最難」；大樂透是「很少中、一中就比較有感」。</strong>各獎項的完整機率表看<a class="text-blue-600 underline" href="/taiwanlottery/probability">中獎機率完整表</a>。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">固定獎金的期望值：花 100 元平均拿回多少？</h2>
          <p class="mb-3">把每個固定獎項的「獎金 × 中獎機率」加起來，就是固定獎部分的期望值：</p>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">彩券</th><th class="border border-gray-200 px-3 py-2 text-left">固定獎期望值（每注）</th><th class="border border-gray-200 px-3 py-2 text-left">花 100 元</th><th class="border border-gray-200 px-3 py-2 text-left">說明</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">威力彩</td><td class="border border-gray-200 px-3 py-2">約 21.05 元</td><td class="border border-gray-200 px-3 py-2">約 21.05 元</td><td class="border border-gray-200 px-3 py-2">只算參獎以下固定獎，不含頭獎、貳獎</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">大樂透</td><td class="border border-gray-200 px-3 py-2">約 14.57 元</td><td class="border border-gray-200 px-3 py-2">約 29.14 元</td><td class="border border-gray-200 px-3 py-2">只算伍獎以下固定獎，不含頭獎至肆獎</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">今彩539</td><td class="border border-gray-200 px-3 py-2">約 27.92 元</td><td class="border border-gray-200 px-3 py-2">約 55.84 元</td><td class="border border-gray-200 px-3 py-2">全部獎項皆固定，這是完整期望值*</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">*今彩539 每期總獎金有上限，中獎注數多時各獎項會被均分縮水，實際期望值會比 55.84 元低一些。威力彩與大樂透加上浮動獎項（頭獎累積越高，期望值越高），總期望值要看當期頭獎金額——用<a class="text-blue-600 underline" href="/taiwanlottery/expected-value">期望值計算器</a>可以直接試算。無論哪一款，長期平均都是花 100 元拿回不到 100 元，彩券是娛樂消費不是投資。</p>

          <!-- AdSense 文章內廣告 -->
          <div class="my-6">
            <ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article" data-ad-format="fluid" data-ad-client="ca-pub-2560043137442562" data-ad-slot="5054429360"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">常見問題</h2>
          <h3 class="font-bold mt-4 mb-1">威力彩和大樂透哪個比較好中？</h3>
          <p class="mb-3">看你說的「好中」是哪一種。任一獎機率威力彩 11.78% 遠高於大樂透單注 3.10%，同樣花 100 元（大樂透買 2 注）也是威力彩 11.78% 對 6.09%。但頭獎機率大樂透較高：同樣花 100 元，大樂透約 1/699 萬，威力彩 1/2,209 萬。</p>
          <h3 class="font-bold mt-4 mb-1">今彩539 真的比較好中嗎？</h3>
          <p class="mb-3">是。單注總中獎率 11.40%，和威力彩接近，但每注只要 50 元；花 100 元買 2 注，至少中一個獎的機率約 21.50%，頭獎機率約 1/28.8 萬，是三款裡最高的。代價是頭獎固定 800 萬元，沒有累積到上億的機會，且最常見的肆獎只是 50 元回本。</p>
          <h3 class="font-bold mt-4 mb-1">買大樂透還是威力彩比較划算？</h3>
          <p class="mb-3">固定獎期望值同樣花 100 元是大樂透約 29.14 元、威力彩約 21.05 元，大樂透略高；但兩者的總期望值都受當期頭獎累積金額影響，頭獎累積越高越接近票價。損益兩平門檻（只算頭獎）威力彩約 22.09 億元、大樂透約 6.99 億元，詳見<a class="text-blue-600 underline" href="/taiwanlottery/expected-value">期望值計算器</a>。</p>
          <h3 class="font-bold mt-4 mb-1">包牌可以提高中獎率嗎？</h3>
          <p class="mb-3">包牌是買下更多組合，中獎機會隨注數等比例增加，但每注機率不變、總花費也等比例增加，不會比較划算。注數與金額用<a class="text-blue-600 underline" href="/taiwanlottery/wheeling">包牌計算器</a>試算；想免費體驗三款彩券的真實中獎節奏，用本站的 <a class="text-blue-600 underline" href="/taiwanlottery">威力彩模擬器</a>、<a class="text-blue-600 underline" href="/taiwanlottery/lotto">大樂透模擬器</a>、<a class="text-blue-600 underline" href="/taiwanlottery/539">今彩539 模擬器</a> 各模擬 1,000 注就很有感。</p>

          <p class="mt-8 text-sm text-gray-500">本頁機率以組合公式計算：威力彩總組合 C(38,6)×8＝22,085,448、中獎組合 2,602,320；大樂透 C(49,6)＝13,983,816、中獎組合 432,824；今彩539 C(39,5)＝575,757、中獎組合 65,621。固定獎金：威力彩參獎 15 萬元至普獎 100 元、大樂透伍獎 2,000 元至普獎 400 元、今彩539 頭獎 800 萬元至肆獎 50 元。獎金與規則以台灣彩券官方公告為準；未滿 18 歲不得購買彩券，請理性投注。</p>
          @include('layouts.taiwanlottery.share')
        </article>
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      {"@type":"Question","name":"威力彩和大樂透哪個比較好中？","acceptedAnswer":{"@type":"Answer","text":"任一獎機率威力彩單注11.78%、大樂透單注3.10%，同樣花100元威力彩11.78%對大樂透買2注6.09%，威力彩比較常中小獎；但頭獎機率大樂透較高，花100元約1/699萬，威力彩1/2,209萬。"}},
      {"@type":"Question","name":"今彩539中獎率多少？","acceptedAnswer":{"@type":"Answer","text":"今彩539單注總中獎率約11.40%，每注50元；花100元買2注至少中一個獎的機率約21.50%，頭獎機率約1/28.8萬，頭獎固定800萬元。"}},
      {"@type":"Question","name":"大樂透總中獎率為什麼最低？","acceptedAnswer":{"@type":"Answer","text":"大樂透沒有安慰獎，最容易的普獎（中3碼）機率約1/61、柒獎（中2碼加特別號）約1/81，總中獎率只有3.10%，約買32注中一次，但中獎最少400元。"}}
    ]}
    </script>
  </body>
</html>
