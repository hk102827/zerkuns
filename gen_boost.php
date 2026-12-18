<?php
// Genuine blade file writer
$content = "<!-- AUTO-GENERATED: boost.blade.php -->
@php \$activeNav='dashboard'; @endphp
@extends('layouts.user-shell')

@section('topbar')
<div class=\"flex items-center justify-between w-full\">
    <div>
        <div class=\"text-xs text-white/60\">Boost</div>
        <div class=\"text-lg font-semibold text-white\">Improve your mining</div>
    <div class=\"flex items-center gap-2\">
        <div class=\"text-right min-w-0\">
            <div class=\"text-[10px] text-white/40\">BALANCE</div>
            <div class=\"text-xs font-semibold text-yellow-400 flex items-center gap-1 justify-end\">
                <i class=\"fa-solid fa-coins text-[10px]\"></i>
                <span id=\"userPoints\">{{ number_format(\$user->points ?? 0) }}</span>
            </div>
        <div class=\"h-8 w-px bg-white/10\"></div>
        <div class=\"text-right min-w-0\">
            <div class=\"text-[10px] text-white/40\">USDT</div>
            <div class=\"text-xs font-semibold text-green-400 flex items-center gap-1 justify-end\">
                <i class=\"fa-brands fa-tether text-[10px]\"></i>
                <span id=\"usdtBalance\">\${{ number_format(\$user->usdt_balance, 2) }}</span>
            </div>
    </div>
@endsection

@section('content')
<style>
*{box-sizing:border-box}
.btabs{display:flex;gap:6px;background:rgba(255,255,255,.04);border-radius:14px;padding:4px;border:1px solid rgba(255,255,255,.06);margin-top:14px;width:100%}
.btab{flex:1;padding:10px 6px;border-radius:10px;font-weight:700;font-size:12px;text-align:center;cursor:pointer;transition:all .25s;border:none;background:transparent;color:#8fa0b7}
.btab.active{background:linear-gradient(135deg,#ffd54d22,#ffbe2d11);color:#ffd54d;box-shadow:0 2px 10px rgba(255,213,77,.08)}
.btab i{margin-right:4px;font-size:12px}
.tpanel{display:none;width:100%}.tpanel.active{display:block}
.shd{display:flex;justify-content:space-between;align-items:center;margin:14px 0 8px;width:100%}
.shd h3{font-size:14px;font-weight:700;color:#fff}
.shd span{font-size:10px;color:#8fa0b7}
.card{background:linear-gradient(135deg,rgba(255,255,255,.06),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:10px 12px;display:flex;align-items:center;gap:10px;margin-bottom:8px;width:100%}
.card:hover{border-color:rgba(255,255,255,.15)}
.card.owned{border-color:rgba(76,175,80,.25);background:linear-gradient(135deg,rgba(76,175,80,.08),rgba(76,175,80,.02))}
.cico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.cbd{flex:1;min-width:0;padding-right:4px}
.ctit{font-weight:700;font-size:12px;color:#fff;line-height:1.3}
.cdesc{font-size:10px;color:#8fa0b7;margin-top:1px;line-height:1.2}
.cbadge{display:inline-block;padding:2px 6px;border-radius:99px;font-size:8px;font-weight:700;margin-top:2px;background:rgba(255,213,77,.15);color:#ffd54d}
.crgt{text-align:right;flex-shrink:0;margin-left:auto;min-width:fit-content}
.cprc{font-weight:800;font-size:14px;color:#ffd54d;white-space:nowrap}
.cprc i{font-size:9px}
.owned .cprc{color:#66bb6a;font-size:11px}
.obadge{display:inline-flex;align-items:center;gap:3px;padding:2px 7px;border-radius:99px;font-size:9px;font-weight:700;background:rgba(76,175,80,.15);color:#66bb6a;white-space:nowrap;margin-top:2px}
.obadge i{font-size:8px}
.bbtn{display:inline-flex;align-items:center;gap:3px;padding:5px 10px;border-radius:99px;font-size:10px;font-weight:700;border:none;cursor:pointer;transition:all .2s;background:linear-gradient(135deg,#00c853,#00e676);color:#0f1419;box-shadow:0 2px 8px rgba(0,200,83,.25);white-space:nowrap;margin-top:2px}
.bbtn:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(0,200,83,.35)}
.bbtn.loading{opacity:.6;pointer-events:none}
.bbtn i{font-size:9px}
.auto{display:flex;align-items:center;gap:10px;padding:10px 12px;background:linear-gradient(135deg,rgba(255,213,77,.06),rgba(255,213,77,.02));border:1px solid rgba(255,213,77,.12);border-radius:14px;margin-bottom:10px;width:100%}
.autoico{width:38px;height:38px;border-radius:10px;background:rgba(255,213,77,.1);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.autoinfo{flex:1;min-width:0}
.autoinfo strong{font-size:12px;color:#fff;display:block}
.autoinfo small{color:#8fa0b7;font-size:9px;display:block;margin-top:1px}
.astat{font-size:9px;font-weight:700;color:#666;margin-top:2px;display:block}
.astat.active{color:#66bb6a}
.tgl{width:42px;height:22px;border-radius:99px;background:rgba(255,255,255,.1);position:relative;cursor:pointer;transition:background .25s;flex-shrink:0;border:1px solid rgba(255,255,255,.05)}
.tgl.active{background:linear-gradient(135deg,#ffd54d,#ffbe2d);border-color:#ffd54d44}
.tgl .knLet me write a completely clean PHP file that will generate the blade file:

<create_file>
<absolute_path>
C:/xampp/htdocs/newhamster/write_boost_final.php</absolute_path>
<content>
<?php
$data = array(
    'topbar' => '<div class="flex items-center justify-between w-full">
    <div>
        <div class="text-xs text-white/60">Boost</div>
        <div class="text-lg font-semibold text-white">Improve your mining</div>
    <div class="flex items-center gap-2">
        <div class="text-right min-w-0">
            <div class="text-[10px] text-white/40">BALANCE</div>
            <div class="text-xs font-semibold text-yellow-400 flex items-center gap-1 justify-end">
                <i class="fa-solid fa-coins text-[10px]"></i>
                <span id="userPoints">{{ number_format($user->points ?? 0) }}</span>
            </div>
        <div class="h-8 w-px bg-white/10"></div>
        <div class="text-right min-w-0">
            <div class="text-[10px] text-white/40">USDT</div>
            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">
