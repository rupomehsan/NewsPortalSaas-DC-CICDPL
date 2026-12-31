@extends('saas.marketing._layout')
@section('title'){{ site_text(':app — নিজের নিউজ পোর্টাল খুলুন', ['app' => $appName]) }}@endsection
@section('description'){{ site_text('বাংলাদেশের সংবাদমাধ্যমের জন্য নিউজ পোর্টাল: খবর, রিপোর্টার, ই-পেপার আর বিজ্ঞাপন। :days দিন ফ্রি ট্রায়াল।', ['days' => $trialDays]) }}@endsection
@section('og_title'){{ site_text(':app — নিজের নিউজ পোর্টাল খুলুন', ['app' => $appName]) }}@endsection
@section('og_description'){{ site_text('খবর, রিপোর্টার আর বিজ্ঞাপন এক প্ল্যাটফর্মে। কোডিং লাগবে না, :days দিন ফ্রি।', ['days' => $trialDays]) }}@endsection

@section('content')
<!-- ===== Hero ===== -->
<header class="hero">
    <div class="wrap">
        <div>
            <span class="eyebrow">{{ site_text('আপনার নিজের নিউজ পোর্টাল') }}</span>
            <h1>{{ site_text('আপনার') }} <span>{{ site_text('নিউজ পোর্টাল') }}</span> {{ site_text('নিজের হাতে') }}</h1>
            <p class="lead">{{ site_text('খবর লিখুন, ছবি দিন, প্রকাশ করুন। রিপোর্টার, সম্পাদক আর বিজ্ঞাপন এক প্যানেলে। কোডিং লাগবে না, ৫ মিনিটে শুরু।') }}</p>
            <div class="hero-cta">
                <a href="{{ $signupUrl }}" class="btn btn-primary">{{ site_text(':days দিন ফ্রি ট্রায়াল শুরু করুন →', ['days' => $num($trialDays)]) }}</a>
                @if($demoUrl)
                    <a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="btn btn-ghost">{{ site_text('ডেমো ওয়েবসাইট দেখুন') }}</a>
                @else
                    <a href="#how" class="btn btn-ghost">{{ site_text('কীভাবে কাজ করে') }}</a>
                @endif
            </div>
            <div class="trust">
                <span>{!! $ic('check', 17) !!} {{ site_text('কোনো কার্ড লাগবে না') }}</span>
                <span>{!! $ic('check', 17) !!} {{ site_text('বাংলা ও English') }}</span>
                <span>{!! $ic('check', 17) !!} {{ site_text('ফ্রি SSL (https)') }}</span>
            </div>
        </div>

        <div class="mock" aria-hidden="true">
            <div class="browser">
                <div class="browser-bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span>
                    <span class="url">{!! $ic('lock', 12) !!} yourname.{{ $baseDomain }}</span></div>
                <div class="shop">
                    <div class="shop-hero">
                        <div><b>{{ site_text('নতুন সেতুর কাজ শেষের পথে') }}</b><small>{{ site_text('জাতীয় · ২৫ মিনিট আগে') }}</small><br><span class="pill">{{ site_text('ব্রেকিং') }}</span></div>
                        <div class="img">{!! $ic('layout', 40) !!}</div>
                    </div>
                    <div class="shop-row">
                        <div><b>{{ site_text('১২টি') }}</b>{{ site_text('খেলা') }}</div>
                        <div><b>{{ site_text('১২টি') }}</b>{{ site_text('অর্থনীতি') }}</div>
                        <div><b>{{ site_text('৮টি') }}</b>{{ site_text('প্রযুক্তি') }}</div>
                    </div>
                    <div class="shop-form"><i style="width:70%"></i><i></i><i style="width:55%"></i><span class="go">{{ site_text('পুরো খবর পড়ুন') }}</span></div>
                </div>
            </div>
            <div class="float f1"><span class="ic">{!! $ic('mail', 18) !!}</span><div><b>{{ site_text('নতুন খবরের তথ্য!') }}</b><small>{{ site_text('পাঠক এলাকার খবর জানালেন') }}</small></div></div>
            <div class="float f2"><span class="ic">{!! $ic('check', 18) !!}</span><div><b>{{ site_text('খবর প্রকাশিত হয়েছে') }}</b><small>{{ site_text('নির্ধারিত সময়ে, সকাল ৮টা') }}</small></div></div>
        </div>
    </div>
</header>

<!-- ===== Problem vs solution ===== -->
<section>
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('কেন দরকার') }}</span>
            <h2>{{ site_text('শুধু ফেসবুকে খবর আর কত দিন?') }}</h2>
            <p>{{ site_text('পেজের পোস্ট দুই দিনেই নিচে চলে যায়, গুগলেও ঠিকমতো আসে না। নিজের ওয়েবসাইটে প্রতিটি খবর থাকে, খুঁজে পাওয়া যায়।') }}</p>
        </div>
        <div class="compare">
            <div class="cmp bad">
                <h3>{!! $ic('x', 22) !!} {{ site_text('শুধু ফেসবুক পেজ দিয়ে') }}</h3>
                <ul>
                    <li>{!! $ic('x', 18) !!}<span>{{ site_text('পুরোনো খবর হারিয়ে যায়, পাঠক খুঁজে পান না') }}</span></li>
                    <li>{!! $ic('x', 18) !!}<span>{{ site_text('বিজ্ঞাপনের জায়গা আর আয় নিজের হাতে থাকে না') }}</span></li>
                    <li>{!! $ic('x', 18) !!}<span>{{ site_text('কে কোন খবর লিখছেন, তার হিসাব থাকে না') }}</span></li>
                    <li>{!! $ic('x', 18) !!}<span>{{ site_text('ক্যাটাগরি ধরে খবর গুছিয়ে দেখানো যায় না') }}</span></li>
                </ul>
            </div>
            <div class="cmp good">
                <h3>{!! $ic('check', 22) !!} {{ site_text(':app দিয়ে', ['app' => $appName]) }}</h3>
                <ul>
                    <li>{!! $ic('check', 18) !!}<span>{{ site_text('ক্যাটাগরি, ট্যাগ আর তারিখ ধরে সব খবর গোছানো থাকে') }}</span></li>
                    <li>{!! $ic('check', 18) !!}<span>{{ site_text('নিজের ওয়েবসাইটে নিজের বিজ্ঞাপন, আয়ও নিজের') }}</span></li>
                    <li>{!! $ic('check', 18) !!}<span>{{ site_text('রিপোর্টার, সম্পাদক আর পাঠকের মেসেজ এক প্যানেলে') }}</span></li>
                    <li>{!! $ic('check', 18) !!}<span>{{ site_text('ফেসবুকে শেয়ার করলে প্রতিটি খবরের নিজের শিরোনাম আর ছবি দেখায়') }}</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== Who is it for ===== -->
<section class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('কারা ব্যবহার করবেন') }}</span>
            <h2>{{ site_text('একজনের পোর্টাল থেকে বড় পত্রিকা, সবার জন্য') }}</h2>
            <p>{{ site_text('ছোট করে শুরু করুন, পাঠক বাড়লে বড় প্যাকেজে যান। আগের সব খবর থেকে যাবে।') }}</p>
        </div>
        <div class="grid g4">
            <div class="card"><div class="ic">{!! $ic('megaphone') !!}</div><h3>{{ site_text('ফেসবুক পেজের খবর') }}</h3><p>{{ site_text('ফেসবুক পেজের পাশাপাশি নিজের ওয়েবসাইট। খবর থাকবে আপনার নিজের ঠিকানায়।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('home') !!}</div><h3>{{ site_text('অনলাইন নিউজ পোর্টাল') }}</h3><p>{{ site_text('রিপোর্টার লিখবেন, সম্পাদক দেখে প্রকাশ করবেন। প্রত্যেক রিপোর্টারের নিজের পাতা।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('briefcase') !!}</div><h3>{{ site_text('ছাপা পত্রিকা') }}</h3><p>{{ site_text('ছাপা কাগজের ই-পেপার, ভিডিও আর একাধিক অফিসের ঠিকানাসহ পুরো ওয়েবসাইট।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('pin') !!}</div><h3>{{ site_text('জেলা ও এলাকার খবর') }}</h3><p>{{ site_text('নিজের এলাকার খবর নিজের নামে। পাঠকও ওয়েবসাইট থেকে তথ্য পাঠাতে পারেন।') }}</p></div>
        </div>
    </div>
</section>

<!-- ===== Features ===== -->
<section id="features">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('ফিচার') }}</span>
            <h2>{{ site_text('একটা নিউজ পোর্টালে যা লাগে, সব আছে') }}</h2>
            <p>{{ site_text('বাংলাদেশের সংবাদমাধ্যমের কথা ভেবে বানানো। কোন প্যাকেজে কী আছে, তা প্যাকেজের নিজের পেজে দেখুন।') }}</p>
        </div>
        <div class="grid g3">
            <div class="card"><div class="ic">{!! $ic('layout') !!}</div><h3>{{ site_text('পত্রিকার মতো ওয়েবসাইট') }}</h3><p>{{ site_text('নিজের লোগো আর রং। প্রধান খবর, ব্রেকিং আর প্রতিটি ক্যাটাগরির আলাদা অংশ, কোড ছাড়া।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('megaphone') !!}</div><h3>{{ site_text('খবর লেখা ও প্রকাশ') }}</h3><p>{{ site_text('শিরোনাম, ছবি, গ্যালারি, ভিডিও, ট্যাগ আর সূত্র। প্রধান খবর আর ব্রেকিং এক ক্লিকে।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('search') !!}</div><h3>{{ site_text('খোঁজা ও আর্কাইভ') }}</h3><p>{{ site_text('পাঠক শব্দ, ক্যাটাগরি, ট্যাগ বা তারিখ দিয়ে পুরোনো খবরও খুঁজে পান।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('calendar') !!}</div><h3>{{ site_text('নির্দিষ্ট সময়ে প্রকাশ') }}</h3><p>{{ site_text('খবর আগে লিখে রাখুন, আপনার দেওয়া সময়ে নিজে থেকেই প্রকাশ হবে।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('chart') !!}</div><h3>{{ site_text('ড্যাশবোর্ড') }}</h3><p>{{ site_text('আজ কয়টা খবর গেল, কোনটা রিভিউয়ের অপেক্ষায়, কোনটা বেশি পড়া হচ্ছে, সব এক নজরে।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('globe') !!}</div><h3>{{ site_text('নিজের ঠিকানা ও ডোমেইন') }}</h3><p>{{ $domainPlans ? site_text('শুরুতেই yourname.:domain। :plans নিজের ডোমেইন (যেমন yourbrand.com) যুক্ত করা যায়।', ['domain' => $baseDomain, 'plans' => $domainPlans]) : site_text('শুরুতেই yourname.:domain।', ['domain' => $baseDomain]) }}</p></div>
            <div class="card"><div class="ic">{!! $ic('star') !!}</div><h3>{{ site_text('মন্তব্য ও খবরের তথ্য') }}</h3><p>{{ site_text('পাঠকের মন্তব্য আগে আপনি দেখবেন, অনুমোদন দিলে তবেই ওয়েবসাইটে আসবে।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('users') !!}</div><h3>{{ site_text('স্টাফ ও রোল-পারমিশন') }}</h3><p>{{ site_text('রিপোর্টার আর সম্পাদক যোগ করুন। কে শুধু লিখবেন আর কে প্রকাশ করবেন, তা ঠিক করে দিন।') }}</p></div>
            <div class="card"><div class="ic">{!! $ic('search') !!}</div><h3>{{ site_text('মার্কেটিং ও SEO') }}</h3><p>{{ site_text('Facebook পিক্সেল ও Conversions API, WhatsApp আর Messenger বোতাম, মেটা টাইটেল ও ফেসবুকে শেয়ারের ছবি, সব নিজে বসান।') }}</p></div>
            @if($fullPlans)
                <div class="card"><div class="ic">{!! $ic('layout') !!}</div><h3>{{ site_text('ই-পেপার') }}</h3><p>{{ site_text('ছাপা পত্রিকার PDF তুলুন। পাঠক তারিখ ধরে আগের সংখ্যাও পাবেন।') }}</p><span class="only">{{ $fullPlans }}</span></div>
                <div class="card"><div class="ic">{!! $ic('megaphone') !!}</div><h3>{{ site_text('ভিডিও গ্যালারি') }}</h3><p>{{ site_text('ভিডিও খবর আর সাক্ষাৎকার এক জায়গায়।') }}</p><span class="only">{{ $fullPlans }}</span></div>
                <div class="card"><div class="ic">{!! $ic('pin') !!}</div><h3>{{ site_text('একাধিক অফিস') }}</h3><p>{{ site_text('প্রতিটি অফিসের ঠিকানা আর ফোন নম্বর দেখান।') }}</p><span class="only">{{ $fullPlans }}</span></div>
            @endif
        </div>
    </div>
</section>

<!-- ===== How it works ===== -->
<section id="how" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('কীভাবে কাজ করে') }}</span>
            <h2>{{ site_text('চার ধাপে ওয়েবসাইট অনলাইনে') }}</h2>
            <p>{{ site_text('সাইনআপ থেকে লাইভ ওয়েবসাইট, নিজেই করতে পারবেন।') }}</p>
        </div>
        <div class="steps">
            <div class="step"><h3>{{ site_text('সাইনআপ করুন') }}</h3><p>{{ site_text('পোর্টালের নাম আর ওয়েবসাইটের ঠিকানা বেছে নিন। ইমেইলে আসা কোড দিয়ে যাচাই করুন।') }}</p><span class="time">{{ site_text('১ মিনিট') }}</span></div>
            <div class="step"><h3>{{ site_text('ওয়েবসাইট তৈরি হয়ে যায়') }}</h3><p>{{ site_text('ডিজাইন করা ওয়েবসাইট আর অ্যাডমিন প্যানেল নিজে থেকে তৈরি হয়।') }}</p><span class="time">{{ site_text('কয়েক সেকেন্ড') }}</span></div>
            <div class="step"><h3>{{ site_text('ওয়েবসাইট সাজান') }}</h3><p>{{ site_text('লোগো, ক্যাটাগরি আর যোগাযোগের নম্বর দিন, তারপর প্রথম খবরটা লিখুন।') }}</p><span class="time">{{ site_text('৩ মিনিট') }}</span></div>
            <div class="step"><h3>{{ site_text('লিংক শেয়ার করুন') }}</h3><p>{{ site_text('খবরের লিংক ফেসবুক বা WhatsApp-এ দিন। কতবার পড়া হলো, ড্যাশবোর্ডে দেখবেন।') }}</p><span class="time">{{ site_text('প্রথম পাঠক!') }}</span></div>
        </div>
    </div>
</section>

<!-- ===== Admin ===== -->
<section>
    <div class="wrap split">
        <div>
            <span class="eyebrow">{{ site_text('অ্যাডমিন প্যানেল') }}</span>
            <h2 style="font-size:clamp(26px,3.2vw,36px)">{{ site_text('পুরো নিউজরুম এক জায়গা থেকে চালান') }}</h2>
            <p style="color:var(--muted);font-size:17.5px;margin:12px 0 0">{{ site_text('মোবাইল বা কম্পিউটার, যেখান থেকে খুশি লগইন করুন।') }}</p>
            <ul class="checks">
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>{{ site_text('রিভিউ ও প্রকাশ') }}</b><span>{{ site_text('রিপোর্টারের লেখা দেখে নিন, ঠিক করুন, তারপর প্রকাশ করুন') }}</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>{{ site_text('কনটেন্ট ম্যানেজমেন্ট') }}</b><span>{{ site_text('ক্যাটাগরি, মেনু, নিজের পেজ আর আমাদের সম্পর্কে, সব নিজে ঠিক করুন') }}</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>{{ site_text('রিপোর্টার, ই-পেপার ও বিজ্ঞাপন') }}</b><span>{{ site_text('কে কী লিখলেন, কোন বিজ্ঞাপনে কত ক্লিক, সব দেখা যায়') }}</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>{{ site_text('বিলিং ও প্ল্যান') }}</b><span>{{ site_text('ব্যবহারের হিসাব, ইনভয়েস, bKash/Nagad বা অনলাইনে পেমেন্ট') }}</span></div></li>
                <li><span class="c">{!! $ic('check', 15) !!}</span><div><b>{{ site_text('সব ডাটা ডাউনলোড') }}</b><span>{{ site_text('যেকোনো সময় নিজের ওয়েবসাইটের সব তথ্য এক্সপোর্ট করুন') }}</span></div></li>
            </ul>
        </div>
        <div class="dash" aria-hidden="true">
            <div class="dash-k">
                <div><small>{{ site_text('আজ প্রকাশিত') }}</small><b>{{ site_text('২৪') }}</b></div>
                <div><small>{{ site_text('আজ পড়া হয়েছে') }}</small><b>{{ site_text('৩৮') }}</b></div>
                <div><small>{{ site_text('রিভিউয়ের অপেক্ষায়') }}</small><b>{{ site_text('৭') }}</b></div>
            </div>
            <div class="bars"><i style="height:35%"></i><i style="height:52%"></i><i style="height:44%"></i><i style="height:68%"></i><i style="height:60%"></i><i style="height:82%"></i><i style="height:74%"></i><i style="height:95%"></i></div>
            <div class="orders">
                <div><span>{{ site_text('তিন সড়কে সাইকেলের লেন') }}</span><span class="st n">{{ site_text('নতুন') }}</span></div>
                <div><span>{{ site_text('শীতের সবজির দাম কমেছে') }}</span><span class="st s">{{ site_text('রিভিউ চলছে') }}</span></div>
                <div><span>{{ site_text('শেষ ওভারে স্বাগতিকদের জয়') }}</span><span class="st d">{{ site_text('প্রকাশিত') }}</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Pricing ===== -->
<section id="pricing" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('প্রাইসিং') }}</span>
            <h2>{{ site_text('সহজ, স্বচ্ছ দাম') }}</h2>
            @if($sameTrial)
                <p>{{ site_text('সব প্ল্যানে :days দিনের ফ্রি ট্রায়াল। কোনো লুকানো চার্জ নেই, যেকোনো সময় প্ল্যান বদলানো বা বাতিল করা যায়।', ['days' => $num($trialDays)]) }}</p>
            @else
                <p>{{ site_text('কোনো লুকানো চার্জ নেই, যেকোনো সময় প্ল্যান বদলানো বা বাতিল করা যায়।') }}</p>
            @endif
        </div>
        @if($plans->isNotEmpty())
            <div class="center"><div class="toggle" role="tablist">
                <button type="button" class="on" data-cycle="monthly">{{ site_text('মাসিক') }}</button>
                <button type="button" data-cycle="yearly">{{ site_text('বাৎসরিক') }} @if($freeMonths)<span class="save">{{ site_text(':months মাস ফ্রি', ['months' => $num($freeMonths)]) }}</span>@endif</button>
                @if($plans->contains(fn ($plan) => $plan->sells('lifetime')))<button type="button" data-cycle="lifetime">{{ site_text('আজীবন') }}</button>@endif
            </div></div>
            <div class="plans">
                @foreach($plans as $plan)
                    <div class="plan {{ $plan->is_featured ? 'feat' : '' }}" @if(!$plan->sells('lifetime')) data-no-lifetime @endif>
                        @if($plan->is_featured)<span class="badge">{{ site_text('সবচেয়ে জনপ্রিয়') }}</span>@endif
                        <img src="/saas/package-{{ $plan->package }}.svg" alt="" width="240" height="150" style="width:100%;height:auto;border-radius:10px;margin-bottom:12px">
                        <h3>{{ $plan->name }}</h3>
                        <div class="for">
                            {{ $plan->words('tagline') }}
                        </div>
                        <div class="price">
                            <span class="p-month">৳{{ $money($plan->price_monthly) }}<small> {{ site_text('/মাস') }}</small></span>
                            <span class="p-year" hidden>৳{{ $money($plan->price_yearly) }}<small> {{ site_text('/বছর') }}</small></span>
                            @if($plan->sells('lifetime'))<span class="p-life" hidden>৳{{ $money($plan->price_lifetime) }}<small> {{ site_text('একবারই') }}</small></span>@endif
                        </div>
                        <div class="yr"><span class="p-year" hidden>{{ site_text('মাসে প্রায় ৳:price', ['price' => $money(round($plan->price_yearly / 12))]) }}</span>@if($plan->sells('lifetime') && (float) $plan->lifetime_yearly_fee > 0)<span class="p-life" hidden>{{ site_text('প্রথম বছর এর মধ্যেই, পরের বছর থেকে বছরে ৳:price সার্ভিস চার্জ', ['price' => $money($plan->lifetime_yearly_fee)]) }}</span>@endif</div>
                        <ul>
                            @include('saas.marketing._limits')
                        </ul>
                        <a href="{{ $signupUrl }}?plan={{ $plan->slug }}" class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-ghost' }}">{{ site_text('ফ্রি ট্রায়াল শুরু করুন') }}</a>
                        <a href="/packages/{{ $plan->slug }}" class="more">{{ site_text('ফিচার, চলমান সাইট ও রিভিউ দেখুন') }} →</a>
                        @if($demos[$plan->package] ?? null)<a href="{{ $demos[$plan->package] }}" target="_blank" rel="noopener" style="display:block;text-align:center;margin-top:10px">{{ site_text('এই প্যাকেজের ডেমো দেখুন') }}</a>@endif
                    </div>
                @endforeach
            </div>
            <p class="price-note">{{ site_text('পেমেন্ট: bKash, Nagad, Rocket বা অনলাইনে কার্ডে। ট্রায়ালের সময় কোনো পেমেন্ট লাগে না।') }}</p>
        @endif
    </div>
</section>

<!-- ===== Trust ===== -->
<section>
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('নিরাপত্তা ও আস্থা') }}</span>
            <h2>{{ site_text('আপনার পোর্টালের তথ্য নিরাপদ') }}</h2>
        </div>
        <div class="trust-grid">
            <div class="tcard"><span class="ic">{!! $ic('shield') !!}</span><div><h3>{{ site_text('প্রতিটি ওয়েবসাইট আলাদা') }}</h3><p>{{ site_text('এক পোর্টালের খসড়া, মেসেজ বা পাঠকের তথ্য অন্য কেউ দেখতে পারে না') }}</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('lock') !!}</span><div><h3>{{ site_text('ফ্রি SSL (https)') }}</h3><p>{{ site_text('প্রতিটি ওয়েবসাইট নিরাপদ সংযোগে চলে, ব্রাউজারে তালার চিহ্নসহ') }}</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('shield') !!}</span><div><h3>{{ site_text('স্প্যাম ঠেকানো') }}</h3><p>{{ site_text('মন্তব্য আর যোগাযোগের ফর্মে রোবট ও বারবার পাঠানো আটকানো হয়') }}</p></div></div>
            <div class="tcard"><span class="ic">{!! $ic('download') !!}</span><div><h3>{{ site_text('ডাটা আপনার') }}</h3><p>{{ site_text('যেকোনো সময় সব তথ্য ডাউনলোড করুন, বাতিলের পরেও কিছুদিন') }}</p></div></div>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section id="faq" class="bg-soft">
    <div class="wrap">
        <div class="sec-head">
            <span class="eyebrow">{{ site_text('প্রশ্নোত্তর') }}</span>
            <h2>{{ site_text('সাধারণ জিজ্ঞাসা') }}</h2>
        </div>
        <div class="faq">
            @foreach($faq as $item)
                <details @if($loop->first) open @endif><summary>{{ $item['q'] }}</summary><p>{!! nl2br(e($item['a'])) !!}</p></details>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== CTA + shop login ===== -->
<section id="login">
    <div class="wrap">
        <div class="cta">
            <h2>{{ site_text('আজই আপনার নিউজ পোর্টাল চালু করুন') }}</h2>
            <p>{{ site_text(':days দিন ফ্রি। কার্ড লাগবে না। ৫ মিনিটে লাইভ।', ['days' => $num($trialDays)]) }}</p>
            <div class="hero-cta">
                <a href="{{ $signupUrl }}" class="btn btn-light">{{ site_text('ফ্রি ওয়েবসাইট খুলুন →') }}</a>
                @if($demoUrl)<a href="{{ $demoUrl }}" target="_blank" rel="noopener" class="btn btn-ghost">{{ site_text('ডেমো দেখুন') }}</a>@endif
            </div>
        </div>

        <div class="center" style="margin-top:42px">
            <h3 style="font-size:20px">{{ site_text('আগে থেকেই ওয়েবসাইট আছে?') }}</h3>
            <p style="color:var(--muted);margin:4px 0 0">{{ site_text('আপনার ওয়েবসাইটের নাম লিখে অ্যাডমিন প্যানেলে যান') }}</p>
            <form class="login-box" id="shopLogin">
                <input id="shopSlug" placeholder="yourname" autocomplete="off" aria-label="{{ site_text('ওয়েবসাইটের নাম') }}" pattern="[a-zA-Z0-9-]{3,40}" required>
                <span>.{{ $baseDomain }}</span>
                <button class="btn btn-primary" type="submit">{{ site_text('লগইন') }}</button>
            </form>
        </div>

        @if($devShops->isNotEmpty())
            <div class="dev">{{ site_text('লোকাল ডেভেলপমেন্ট, ডেমো ওয়েবসাইট:') }}
                @foreach($devShops as $shop)
                    <a style="color:var(--brand)" href="{{ request()->getScheme() }}://{{ $shop->slug }}.{{ $baseDomain }}{{ in_array(request()->getPort(), [80, 443]) ? '' : ':' . request()->getPort() }}">{{ $shop->name }}</a>@if(!$loop->last), @endif
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Monthly / yearly price toggle
    document.querySelectorAll('.toggle button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cycle = btn.dataset.cycle;
            document.querySelectorAll('.toggle button').forEach(function (b) { b.classList.toggle('on', b === btn); });
            [['.p-month', 'monthly'], ['.p-year', 'yearly'], ['.p-life', 'lifetime']].forEach(function (pair) {
                document.querySelectorAll(pair[0]).forEach(function (el) { el.hidden = cycle !== pair[1]; });
            });
            document.querySelectorAll('[data-no-lifetime]').forEach(function (el) { el.hidden = cycle === 'lifetime'; });
        });
    });

    // "Already have a shop?" → https://{slug}.{base}/login
    document.getElementById('shopLogin').addEventListener('submit', function (e) {
        e.preventDefault();
        var slug = document.getElementById('shopSlug').value.trim().toLowerCase().replace(/[^a-z0-9-]/g, '');
        if (!slug) return;
        var port = location.port ? ':' + location.port : '';
        location.href = location.protocol + '//' + slug + '.{{ $baseDomain }}' + port + '/login';
    });
</script>
@endpush
