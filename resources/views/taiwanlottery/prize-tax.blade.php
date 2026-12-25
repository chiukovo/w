<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '樂透中獎要扣多少稅？20% 所得稅＋0.4% 印花稅實領試算與領獎地點',
    'description' => '威力彩、大樂透、今彩539 中獎實領多少？每注獎金 5,000 元（含）以下免扣稅，超過按全額扣 20% 所得稅，現金或匯款再扣 0.4% 印花稅。線上試算實領金額，附兌獎地點級距與 3 個月期限整理。',
    'keywords' => '樂透中獎扣稅,彩券中獎稅金,威力彩中獎實領,大樂透扣稅,今彩539頭獎實領,印花稅,兌獎地點,領獎期限',
])

  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-4xl mx-auto px-4">
        <article class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 mb-10 text-gray-800 leading-relaxed">
          <h1 class="text-3xl font-bold text-center mb-4 text-blue-700">樂透中獎要扣多少稅？實領金額試算</h1>
          <p class="mb-6">中獎金額不是實領金額。依財政部規定，政府舉辦獎券的中獎獎金採<strong>分離課稅</strong>：<strong>每注（每聯）獎額 5,000 元（含）以下免扣繳；超過 5,000 元，按給付全額扣取 20% 所得稅</strong>，扣完就結束，不併入綜合所得申報，也不能抵稅或退稅。以現金或匯款領取時，通常再扣 <strong>0.4%（千分之四）印花稅</strong>；改領支票可免這筆印花稅。換句話說，大獎以匯款領取實領約為獎金的 <strong>79.6%</strong>，領支票約 <strong>80%</strong>。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">線上試算：中獎實領多少？</h2>
          <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 sm:p-6">
            <label class="block text-sm font-semibold text-gray-700">單注中獎金額（元，未扣稅）
              <input id="taxPrize" type="number" min="0" step="100" value="8000000" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 bg-white">
            </label>
            <div id="taxResult" class="mt-4 text-base sm:text-lg font-bold text-blue-800"></div>
            <p class="mt-2 text-sm text-gray-600">試算方式：獎額超過 5,000 元時，所得稅＝獎金×20%，印花稅＝獎金×0.4%（現金／匯款）。多人均分頭獎時，先用「你分到的單注金額」試算。實際扣繳以兌獎單位計算為準。</p>
          </div>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="4384181187" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">常見獎金實領對照表</h2>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">單注獎金（未扣稅）</th><th class="border border-gray-200 px-3 py-2 text-left">所得稅 20%</th><th class="border border-gray-200 px-3 py-2 text-left">印花稅 0.4%（現金／匯款）</th><th class="border border-gray-200 px-3 py-2 text-left">實領（匯款）</th><th class="border border-gray-200 px-3 py-2 text-left">實領（支票）</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">4,000 元</td><td class="border border-gray-200 px-3 py-2">免扣</td><td class="border border-gray-200 px-3 py-2">—</td><td class="border border-gray-200 px-3 py-2">4,000 元</td><td class="border border-gray-200 px-3 py-2">4,000 元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">20,000 元（今彩539 貳獎）</td><td class="border border-gray-200 px-3 py-2">4,000 元</td><td class="border border-gray-200 px-3 py-2">80 元</td><td class="border border-gray-200 px-3 py-2">15,920 元</td><td class="border border-gray-200 px-3 py-2">16,000 元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">100,000 元</td><td class="border border-gray-200 px-3 py-2">20,000 元</td><td class="border border-gray-200 px-3 py-2">400 元</td><td class="border border-gray-200 px-3 py-2">79,600 元</td><td class="border border-gray-200 px-3 py-2">80,000 元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">800 萬元（今彩539 頭獎）</td><td class="border border-gray-200 px-3 py-2">160 萬元</td><td class="border border-gray-200 px-3 py-2">3.2 萬元</td><td class="border border-gray-200 px-3 py-2">636.8 萬元</td><td class="border border-gray-200 px-3 py-2">640 萬元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">1 億元</td><td class="border border-gray-200 px-3 py-2">2,000 萬元</td><td class="border border-gray-200 px-3 py-2">40 萬元</td><td class="border border-gray-200 px-3 py-2">7,960 萬元</td><td class="border border-gray-200 px-3 py-2">8,000 萬元</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">10 億元</td><td class="border border-gray-200 px-3 py-2">2 億元</td><td class="border border-gray-200 px-3 py-2">400 萬元</td><td class="border border-gray-200 px-3 py-2">7.96 億元</td><td class="border border-gray-200 px-3 py-2">8 億元</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 text-sm text-gray-600">注意門檻是「每注」獎額，不是整張彩券加總的每一筆小獎。剛好 5,000 元免扣所得稅；5,001 元起整筆按全額扣 20%，不是只扣超過的部分。</p>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">去哪裡領？看未扣稅金額級距</h2>
          <div class="overflow-x-auto">
          <table class="w-full text-sm border border-gray-200">
            <thead class="bg-blue-50"><tr><th class="border border-gray-200 px-3 py-2 text-left">未扣稅中獎金額</th><th class="border border-gray-200 px-3 py-2 text-left">兌獎地點</th></tr></thead>
            <tbody>
              <tr><td class="border border-gray-200 px-3 py-2">5,000 元（含）以下</td><td class="border border-gray-200 px-3 py-2">電腦型彩券經銷商（彩券行）、中國信託國內營業單位或指定金融機構</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">5,001 元至 500 萬元</td><td class="border border-gray-200 px-3 py-2">中國信託國內營業單位或指定金融機構，帶中獎彩券與身分證明文件</td></tr>
              <tr><td class="border border-gray-200 px-3 py-2">超過 500 萬元</td><td class="border border-gray-200 px-3 py-2">先撥中國信託高額兌獎專線 0800-024-500 預約，由專人安排時間與地點，不要直接衝櫃檯</td></tr>
            </tbody>
          </table>
          </div>
          <p class="mt-3 mb-3"><strong>兌獎期限：開獎日次日起 3 個月內</strong>，逾期視同放棄、獎金歸入公益盈餘，不能補領；截止日若非銀行營業日，順延至次一銀行營業日。未滿 18 歲不得購買、也不得兌領。彩券遺失不能掛失止付，中獎後先在券背簽名、妥善保管正本，不要把完整票面或條碼公開貼上網。</p>
          <p class="mb-3">集資合買中大獎時，獎金先扣稅再分配；分配轉帳若沒有合買證明，可能被視為贈與而有贈與稅問題，合買前先留下出資紀錄與約定，金額大時諮詢稅務專業人員。</p>

          <!-- 廣告 -->
          <div class="my-8">
            <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2560043137442562" data-ad-slot="5054429360" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
          </div>

          <h2 class="text-2xl font-bold mt-8 mb-3 text-blue-700">扣稅後再看機率與期望值</h2>
          <p class="mb-3">實領只有約八成，代表期望值還要再打八折：頭獎累積多少才划算，用<a class="text-blue-600 underline" href="/taiwanlottery/expected-value">期望值計算器</a>先算未扣稅版本，再乘上 0.796 就是匯款實領的期望值量級。各獎項到底多難中，看<a class="text-blue-600 underline" href="/taiwanlottery/probability">中獎機率完整表</a>；三款彩券同樣花 100 元哪個好中，看<a class="text-blue-600 underline" href="/taiwanlottery/compare">威力彩 vs 大樂透 vs 今彩539 比較</a>。春節加碼與連開日期則整理在<a class="text-blue-600 underline" href="/taiwanlottery/spring-festival-2027">2027 春節連開頁</a>。</p>

          <p class="mt-8 text-sm text-gray-500">本頁稅率依據財政部稅務入口網「政府舉辦的獎券中獎獎金如何課稅」：每聯（組、注）獎額不超過 5,000 元免予扣繳，超過者按給付全額扣取 20%，分離課稅不併計綜合所得。兌獎級距、期限與專線以台灣彩券及中國信託官方公告為準。未滿 18 歲不得購買彩券，請理性投注，把彩券當娛樂消費而非投資。</p>
          @include('layouts.taiwanlottery.share')
        </article>
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>
    <script>
      (function () {
        function fmt(x) { return Math.round(x).toLocaleString('zh-TW'); }
        function update() {
          var p = Math.max(0, parseFloat(document.getElementById('taxPrize').value) || 0);
          var el = document.getElementById('taxResult');
          if (p <= 5000) {
            el.textContent = '單注獎金 ' + fmt(p) + ' 元：5,000 元（含）以下免扣所得稅，實領 ' + fmt(p) + ' 元。可至彩券行、中國信託或指定金融機構兌領。';
          } else {
            var tax = p * 0.2, stamp = p * 0.004;
            var place = p > 5000000 ? '超過 500 萬元，先撥 0800-024-500 預約高額兌獎。' : '至中國信託國內營業單位或指定金融機構兌領，帶彩券與身分證明。';
            el.textContent = '單注獎金 ' + fmt(p) + ' 元：所得稅 ' + fmt(tax) + ' 元、印花稅 ' + fmt(stamp) + ' 元，匯款實領約 ' + fmt(p - tax - stamp) + ' 元；改領支票免印花稅，實領約 ' + fmt(p - tax) + ' 元。' + place;
          }
        }
        document.getElementById('taxPrize').addEventListener('input', update);
        update();
      })();
    </script>
    <script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
      {"@type":"Question","name":"樂透中獎要扣多少稅？","acceptedAnswer":{"@type":"Answer","text":"每注獎額5,000元（含）以下免扣繳；超過5,000元按給付全額扣取20%所得稅，分離課稅不併入綜合所得。現金或匯款領取再扣0.4%印花稅，改領支票可免印花稅，大獎匯款實領約為獎金的79.6%。"}},
      {"@type":"Question","name":"今彩539頭獎800萬元實領多少？","acceptedAnswer":{"@type":"Answer","text":"800萬元扣20%所得稅160萬元，匯款再扣0.4%印花稅3.2萬元，實領636.8萬元；改領支票免印花稅，實領640萬元。超過500萬元須先撥0800-024-500預約兌獎。"}},
      {"@type":"Question","name":"彩券中獎多久內要領？去哪裡領？","acceptedAnswer":{"@type":"Answer","text":"兌獎期限為開獎日次日起3個月內，逾期視同放棄。5,000元（含）以下可至彩券行兌領；5,001元至500萬元至中國信託或指定金融機構；超過500萬元先撥0800-024-500預約。"}}
    ]}
    </script>
  </body>
</html>
