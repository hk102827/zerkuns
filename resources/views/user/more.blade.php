@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
    .more-page { width:100%; max-width:980px; min-width:0; margin:0 auto; padding:18px 0 20px; }
    .more-section { display:contents; }
    .more-section-heading { display:none; }
    .more-grid { display:grid; grid-template-columns:minmax(0,1fr); gap:10px; }
    .more-link { display:flex; width:100%; min-width:0; min-height:68px; align-items:center; gap:12px; padding:12px 14px; border:1px solid rgba(40,145,255,.17); border-radius:16px; background:linear-gradient(145deg,rgba(16,35,65,.76),rgba(8,20,38,.85)); color:#f5f9ff; text-decoration:none; transition:transform .18s ease,border-color .18s ease,background .18s ease; }
    .more-link:hover { transform:translateY(-2px); border-color:rgba(0,217,255,.4); background:linear-gradient(145deg,rgba(16,49,82,.88),rgba(8,20,38,.94)); }
    .more-link:focus-visible { outline:2px solid #52dbff; outline-offset:3px; }
    .more-link-icon { display:grid; width:40px; height:40px; flex:0 0 auto; place-items:center; border:1px solid rgba(0,217,255,.18); border-radius:12px; background:rgba(0,169,255,.1); color:#52dbff; font-size:15px; }
    .more-link-copy { min-width:0; flex:1; }
    .more-link-title { display:block; color:#f5f9ff; font-size:13px; font-weight:800; line-height:1.35; overflow-wrap:anywhere; }
    .more-link-description { display:block; margin-top:4px; color:#8da6c5; font-size:9px; line-height:1.4; }
    .more-link-arrow { flex:0 0 auto; color:#6f94b5; font-size:10px; }
    @media(min-width:560px) { .more-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(min-width:900px) { .more-grid { grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; } .more-link { min-height:92px; padding:16px 18px; } .more-link-icon { width:46px; height:46px; font-size:17px; } .more-link-title { font-size:14px; } }
    @media(max-width:380px) { .more-link { min-height:64px; gap:9px; padding:10px 12px; } .more-link-icon { width:36px; height:36px; border-radius:11px; font-size:14px; } .more-link-title { font-size:12px; } }
    @media(prefers-reduced-motion:reduce) { .more-link:hover { transform:none; } }
</style>

<div class="more-page">
    <div class="more-grid">
            <a href="{{ route('user.traders') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-user-shield"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Traders</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>
            <a href="{{ route('user.exchange') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-right-left"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Exchange</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>

            <a href="{{ route('user.more.promotion') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-bullhorn"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Promote yourself</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>
            <a href="{{ route('user.collab.now') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-handshake"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Collab Now</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>

            <a href="{{ route('user.more.social') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-share-nodes"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Zerkun officials</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>
            <a href="{{ route('user.collab.projects') }}" class="more-link">
                <span class="more-link-icon"><i class="fa-solid fa-handshake-angle"></i></span>
                <span class="more-link-copy"><span class="more-link-title">Collabed projects</span></span>
                <i class="more-link-arrow fa-solid fa-chevron-right"></i>
            </a>
    </div>
</div>
@endsection
