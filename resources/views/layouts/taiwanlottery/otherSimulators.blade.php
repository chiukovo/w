{{-- 其他模擬器互連區塊；$current: power|lotto|539 --}}
<div class="mt-6 bg-white rounded-2xl shadow-xl p-4 sm:p-6">
    <h2 class="text-lg sm:text-xl font-bold text-slate-700 mb-3 text-center">其他彩券模擬器</h2>
    <div class="flex flex-wrap justify-center gap-3">
        @if(($current ?? '') !== 'power')
        <a href="/taiwanlottery" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 px-5 rounded-full transition">威力彩模擬器</a>
        @endif
        @if(($current ?? '') !== 'lotto')
        <a href="/taiwanlottery/lotto" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 px-5 rounded-full transition">大樂透模擬器</a>
        @endif
        @if(($current ?? '') !== '539')
        <a href="/taiwanlottery/539" class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 px-5 rounded-full transition">今彩539 模擬器</a>
        @endif
        <a href="/taiwanlottery/probability" class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold py-2 px-5 rounded-full transition">中獎機率完整表</a>
        <a href="/taiwanlottery/wheeling" class="inline-block bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold py-2 px-5 rounded-full transition">包牌計算器</a>
        <a href="/taiwanlottery/expected-value" class="inline-block bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold py-2 px-5 rounded-full transition">期望值計算器</a>
        <a href="/taiwanlottery/compare" class="inline-block bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold py-2 px-5 rounded-full transition">哪個好中比較</a>
    </div>
    <p class="text-center text-xs sm:text-sm text-gray-500 mt-3">三款彩券頭獎機率差很多：威力彩 1/22,085,448、大樂透 1/13,983,816、今彩539 1/575,757。模擬只是娛樂與機率教育，不保證中獎。</p>
</div>

<!-- AdSense 文章內廣告（模擬器互連下方） -->
<div class="my-6">
    <ins class="adsbygoogle"
         style="display:block; text-align:center;"
         data-ad-layout="in-article"
         data-ad-format="fluid"
         data-ad-client="ca-pub-2560043137442562"
         data-ad-slot="5054429360"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
</div>
