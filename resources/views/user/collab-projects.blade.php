@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.collab-projects{max-width:980px;margin:0 auto;padding:14px 0 28px}.collab-projects-hero{position:relative;overflow:hidden;padding:clamp(20px,4vw,30px);border:1px solid rgba(0,217,255,.2);border-radius:20px;background:radial-gradient(circle at 90% 0%,rgba(0,169,255,.18),transparent 46%),linear-gradient(145deg,#102847,#091629 76%);box-shadow:0 14px 38px rgba(0,0,0,.2)}.collab-projects-hero i{display:grid;width:44px;height:44px;place-items:center;border:1px solid rgba(0,217,255,.22);border-radius:14px;background:rgba(0,169,255,.12);color:#52dbff;font-size:20px}.collab-projects-hero h1{margin-top:12px;font-size:clamp(20px,4vw,28px);font-weight:850;color:#fff;letter-spacing:-.03em}.collab-projects-hero p{margin-top:5px;font-size:11px;color:#9bb2ce;line-height:1.6}.collab-project-card{position:relative;overflow:hidden;padding:clamp(15px,3vw,20px);border:1px solid rgba(40,145,255,.18);border-radius:16px;background:linear-gradient(145deg,rgba(16,35,65,.82),rgba(8,20,38,.9));box-shadow:inset 0 1px rgba(255,255,255,.025);margin-top:11px;transition:transform .18s ease,border-color .18s ease}.collab-project-card:hover{transform:translateY(-2px);border-color:rgba(0,217,255,.35)}.collab-project-title{font-size:15px;font-weight:850;color:#f5f9ff}.collab-project-meta{font-size:10px;color:#52dbff;margin-top:4px}.collab-project-desc{font-size:12px;color:#b5c5d8;line-height:1.65;margin-top:11px;white-space:pre-line}.collab-project-link{display:inline-flex;align-items:center;gap:7px;margin-top:13px;padding:9px 13px;border:1px solid rgba(0,217,255,.25);border-radius:10px;background:linear-gradient(100deg,#087bff,#00a9ff);color:#04111f;text-decoration:none;font-size:10px;font-weight:850;box-shadow:0 6px 16px rgba(0,132,255,.18)}.collab-project-empty{padding:34px 14px;border:1px dashed rgba(40,145,255,.22);border-radius:16px;text-align:center;color:#8da6c5;font-size:11px}
</style>

<div class="collab-projects">
    <section class="collab-projects-hero">
        <i class="fa-solid fa-handshake"></i>
        <h1>Collabed Projects</h1>
        <p>Browse approved collaboration projects from the community.</p>
    </section>

    <div class="mt-4">
        @forelse($projects as $project)
            <article class="collab-project-card">
                <div class="collab-project-title">{{ $project->title }}</div>
                <div class="collab-project-meta">{{ $project->platform ?: 'Community project' }}</div>
                <div class="collab-project-desc">{{ $project->description }}</div>
                @if($project->link)
                    <a href="{{ $project->link }}" target="_blank" rel="noopener" class="collab-project-link">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Open Project
                    </a>
                @endif
            </article>
        @empty
            <div class="collab-project-empty">
                <i class="fa-solid fa-diagram-project text-2xl opacity-40"></i>
                <p class="mt-2">No approved collab projects yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
