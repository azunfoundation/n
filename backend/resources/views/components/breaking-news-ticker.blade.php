@php
    $breakingNews = \App\Models\BreakingNews::active()->get();
@endphp

@if($breakingNews->count() > 0)
<div class="breaking-news-ticker" style="background: #ef4444; color: white; overflow: hidden; white-space: nowrap; padding: 10px 0; font-family: sans-serif; position: relative;">
    <div class="ticker-content" style="display: inline-block; animation: ticker 30s linear infinite; padding-left: 100%;">
        @foreach($breakingNews as $news)
            <span style="margin-right: 50px; font-weight: bold;">
                🚨 {{ $news->title }}
                @if($news->url)
                    <a href="{{ $news->url }}" style="color: white; text-decoration: underline; margin-left: 5px;" target="_blank">Read More</a>
                @endif
            </span>
        @endforeach
    </div>
</div>

<style>
@keyframes ticker {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}
.breaking-news-ticker:hover .ticker-content {
    animation-play-state: paused;
}
</style>
@endif
