<!DOCTYPE html>
<html lang="zh-TW">
  @include('layouts.taiwanlottery.main', [
    'title' => '台灣彩券模擬器 | 威力彩、大樂透、今彩539 免費模擬與中獎機率',
    'description' => '免費台灣彩券模擬工具：威力彩、大樂透、今彩539 線上模擬下注，搭配各獎項中獎機率完整表。先看懂真實機率，再決定要不要買，理性娛樂不迷信。',
    'keywords' => '台灣彩券模擬器,威力彩模擬器,大樂透模擬器,今彩539模擬器,樂透模擬,中獎機率,彩券機率',
  ])
  <body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen">
    <div id="app" v-cloak>
      @include('layouts.taiwanlottery.header')
      <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-slate-800 mb-4 sm:mb-6 mt-2 sm:mt-4 text-center tracking-tight">🎲 台灣彩券模擬器</h1>
        <p class="max-w-3xl mx-auto text-center text-sm sm:text-base text-gray-700 mb-8 sm:mb-10">這裡是免費的彩券模擬與機率教育工具：威力彩、大樂透、今彩539 都可以線上模擬下注，一次跑上百上千注，親眼看看中獎到底有多難。模擬不用錢、不用註冊，數字都是隨機產生，跟真實開獎一樣沒有規律可循——先看懂機率，再決定要不要花錢買，理性娛樂不迷信。</p>

        <!-- 三款模擬器卡片 -->
        <div class="grid sm:grid-cols-3 gap-4 sm:gap-6 max-w-5xl mx-auto">
          <a href="/taiwanlottery" class="block bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition">
            <h2 class="text-2xl font-bold text-blue-700 mb-2">威力彩模擬器</h2>
            <p class="text-sm text-gray-600 mb-3">第一區 38 選 6 ＋ 第二區 8 選 1，每注 100 元。獎項最多，中任一獎機率約 1/8.5。</p>
            <p class="text-sm text-gray-800 mb-4">頭獎機率 <strong>1 / 22,085,448</strong></p>
            <span class="inline-block bg-blue-600 text-white text-sm font-semibold py-2 px-5 rounded-full">開始模擬威力彩</span>
          </a>
          <a href="/taiwanlottery/lotto" class="block bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition">
            <h2 class="text-2xl font-bold text-blue-700 mb-2">大樂透模擬器</h2>
            <p class="text-sm text-gray-600 mb-3">49 選 6，另開特別號，每注 50 元。台灣最經典的樂透玩法。</p>
            <p class="text-sm text-gray-800 mb-4">頭獎機率 <strong>1 / 13,983,816</strong></p>
            <span class="inline-block bg-blue-600 text-white text-sm font-semibold py-2 px-5 rounded-full">開始模擬大樂透</span>
          </a>
          <a href="/taiwanlottery/539" class="block bg-white rounded-2xl shadow-xl p-6 hover:shadow-2xl hover:-translate-y-1 transition">
            <h2 class="text-2xl font-bold text-blue-700 mb-2">今彩539 模擬器</h2>
            <p class="text-sm text-gray-600 mb-3">39 選 5，每注 50 元。頭獎機率是三款中最高的，每天開獎。</p>
            <p class="text-sm text-gray-800 mb-4">頭獎機率 <strong>1 / 575,757</strong></p>
            <span class="inline-block bg-blue-600 text-white text-sm font-semibold py-2 px-5 rounded-full">開始模擬今彩539</span>
          </a>
        </div>

        <!-- AdSense 展示廣告 -->
        <div class="my-6 max-w-5xl mx-auto">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="ca-pub-2560043137442562"
                 data-ad-slot="4384181187"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>

        <!-- 機率與文章入口 -->
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-6 max-w-5xl mx-auto">
          <a href="/taiwanlottery/probability" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">📊 中獎機率完整表</h2>
            <p class="text-sm text-gray-700">威力彩、大樂透、今彩539 每個獎項的中獎機率與組合公式逐步算法，數字都可以自己驗算。買之前先看懂機率。</p>
          </a>
          <a href="/taiwanlottery/wheeling" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">🧮 包牌計算器</h2>
            <p class="text-sm text-gray-700">威力彩、大樂透、今彩539 包幾個號碼是幾注、多少錢？線上試算包牌注數、金額與頭獎機率，附完整對照表。</p>
          </a>
          <a href="/taiwanlottery/expected-value" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">💰 期望值計算器</h2>
            <p class="text-sm text-gray-700">頭獎累積到幾億才划算？威力彩約 22.09 億、大樂透約 6.99 億才是只算頭獎的損益兩平。線上試算每注期望值與回報率。</p>
          </a>
          <a href="/taiwanlottery/spring-festival-2027" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">🧧 2027 大樂透春節連開 20 天</h2>
            <p class="text-sm text-gray-700">2/1–2/20 連續 20 天開獎，今彩539 兩個星期日也加開。完整日期期別表、預算試算與加碼獎金公布進度。</p>
          </a>
          <a href="/taiwanlottery/compare" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">⚖️ 威力彩 vs 大樂透 vs 今彩539 哪個好中？</h2>
            <p class="text-sm text-gray-700">同樣花 100 元：任一獎機率今彩539 約 21.50%、威力彩 11.78%、大樂透 6.09%。頭獎、固定獎期望值一次比完。</p>
          </a>
          <a href="/taiwanlottery/prize-tax" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">🧾 中獎扣稅與領獎試算</h2>
            <p class="text-sm text-gray-700">中獎實領多少？超過 5,000 元扣 20% 所得稅、匯款再扣 0.4% 印花稅，大獎實領約 79.6%。線上試算＋兌獎地點級距與 3 個月期限。</p>
          </a>
          <a href="/taiwanlottery/articles" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">📚 彩券攻略文章</h2>
            <p class="text-sm text-gray-700">頭獎機率解析、獎金紀錄、歷史號碼統計等機率教育文章，幫你用數字而不是感覺看彩券。</p>
          </a>
          <a href="/rolovec" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">⚔️ RO 精煉模擬器</h2>
            <p class="text-gray-600">守護永恆的愛 Classic 裝備衝裝成功率真實模擬，先算花費再衝裝。</p>
          </a>
          <a href="/lineage" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">🃏 天堂W 模擬抽卡</h2>
            <p class="text-gray-600">免費模擬抽卡機率，看看自己臉黑不黑，再決定要不要課金。</p>
          </a>
          <a href="/lineage/rank" class="block bg-blue-50 border border-blue-100 rounded-2xl p-6 hover:bg-blue-100 transition">
            <h2 class="text-xl font-bold text-blue-700 mb-2">🏆 天堂W 抽卡排行榜</h2>
            <p class="text-gray-600">玩家模擬抽卡戰績排行，歐洲人與非洲人一目了然。</p>
          </a>
        </div>

        <!-- 使用說明 -->
        <div class="mt-8 sm:mt-12 bg-white rounded-2xl shadow-xl p-4 sm:p-8 max-w-5xl mx-auto text-gray-800 leading-relaxed">
          <h2 class="text-2xl font-bold mb-4 text-blue-700">模擬器怎麼用？</h2>
          <p class="mb-3">選一款彩券進入模擬頁，設定你假設的開獎號碼和模擬注數，按下開始後系統會隨機產生每一注號碼並即時對獎，統計各獎項中了幾注、總花費與總獎金。跑個 1,000 注，你會很直觀地感受到：小獎偶爾出現，頭獎幾乎永遠等不到——這正是機率的真實樣子。</p>
          <p class="mb-3">要提醒的是，模擬結果和真實開獎完全無關，過去的號碼不會影響未來的開獎，任何「包牌」「明牌」都改變不了每一注的中獎機率。本站只做模擬與機率教育，不提供投注建議，也不保證任何中獎結果。</p>
          <p>想先看數字再玩，可以先讀<a href="/taiwanlottery/probability" class="text-blue-600 underline hover:text-blue-900">中獎機率完整表</a>；想直接試手氣，就從上面的<a href="/taiwanlottery" class="text-blue-600 underline hover:text-blue-900">威力彩模擬器</a>、<a href="/taiwanlottery/lotto" class="text-blue-600 underline hover:text-blue-900">大樂透模擬器</a>或<a href="/taiwanlottery/539" class="text-blue-600 underline hover:text-blue-900">今彩539 模擬器</a>開始。</p>
        </div>

        @include('layouts.taiwanlottery.article')
        @include('layouts.taiwanlottery.footer')
      </div>
    </div>

    <script type="application/ld+json">
    {"@context":"https://schema.org","@graph":[
      {"@type":"WebSite","name":"台灣彩券模擬器","url":"https://94ichouo.com/","inLanguage":"zh-TW"},
      {"@type":"ItemList","name":"彩券模擬器","itemListElement":[
        {"@type":"ListItem","position":1,"name":"威力彩模擬器","url":"https://94ichouo.com/taiwanlottery"},
        {"@type":"ListItem","position":2,"name":"大樂透模擬器","url":"https://94ichouo.com/taiwanlottery/lotto"},
        {"@type":"ListItem","position":3,"name":"今彩539 模擬器","url":"https://94ichouo.com/taiwanlottery/539"},
        {"@type":"ListItem","position":4,"name":"中獎機率完整表","url":"https://94ichouo.com/taiwanlottery/probability"}
      ]}
    ]}
    </script>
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
  </body>
</html>
