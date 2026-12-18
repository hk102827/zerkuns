@php $activeNav = 'more'; @endphp
@extends('layouts.user-shell')

@section('content')
<style>
.collab-history{padding-top:14px}.collab-history-hero{padding:20px;border:1px solid rgba(0,217,255,.2);border-radius:16px;background:radial-gradient(circle at 50% 0%,rgba(0,169,255,.16),transparent 65%),linear-gradient(145deg,rgba(16,35,65,.88),rgba(5,11,24,.96));text-align:center}.collab-history-hero i{font-size:28px;color:#52dbff}.collab-history-hero h1{margin-top:8px;font-size:20px;font-weight:800;color:#fff}.collab-history-hero p{margin-top:5px;font-size:11px;color:#8da6c5;line-height:1.5}.collab-history-card{margin-top:10px;padding:15px;border:1px solid rgba(40,145,255,.16);border-radius:13px;background:linear-gradient(145deg,rgba(16,35,65,.72),rgba(8,20,38,.84))}.collab-history-title{color:#fff;font-size:14px;font-weight:800}.collab-history-meta{margin-top:4px;color:#52dbff;font-size:10px}.collab-history-copy{margin-top:9px;color:#a8b4c1;font-size:11px;line-height:1.55}.collab-history-details{margin-top:10px;display:grid;gap:8px}.collab-history-label{color:#7188a5;font-size:9px;font-weight:750;letter-spacing:.06em;text-transform:uppercase}.collab-history-value{margin-top:3px;color:#dcecff;font-size:11px;line-height:1.5;overflow-wrap:anywhere}.collab-history-empty{margin-top:12px;padding:30px 12px;border:1px dashed rgba(40,145,255,.18);border-radius:13px;text-align:center;color:#8da6c5;font-size:11px}.collab-status{display:inline-flex;align-items:center;border-radius:999px;padding:5px 9px;font-size:9px;font-weight:800}.collab-status-pending{background:rgba(0,217,255,.1);color:#8eeaff}.collab-status-awaiting{background:rgba(250,204,21,.1);color:#fde68a}.collab-status-approved{background:rgba(32,230,160,.1);color:#53e6b3}.collab-status-rejected{background:rgba(255,110,110,.1);color:#ffb6b6}
</style>

<div class="collab-history">
    <section class="collab-history-hero">
        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
        <h1>Collaboration Request History</h1>
        <p>Review your submitted requests and see their payment and admin review status.</p>
    </section>

    @forelse($requests as $project)
        @php
            $statusLabel = match ($project->status) {
                'pending' => $project->paid_at ? 'Pending review' : 'Awaiting payment',
                'awaiting_payment' => 'Awaiting payment',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                default => ucfirst(str_replace('_', ' ', $project->status)),
            };
            $statusClass = match ($project->status) {
                'pending' => $project->paid_at ? 'collab-status-pending' : 'collab-status-awaiting',
                'awaiting_payment' => 'collab-status-awaiting',
                'approved' => 'collab-status-approved',
                'rejected' => 'collab-status-rejected',
                default => 'collab-status-pending',
            };
        @endphp
        <article class="collab-history-card">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="collab-history-title">{{ $project->title }}</h2>
                    <div class="collab-history-meta">{{ $project->platform ?: 'Collaboration request' }}</div>
                </div>
                <span class="collab-status {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
            <p class="collab-history-copy">{{ $project->description }}</p>
            <div class="collab-history-details">
                @if($project->link)
                    <div>
                        <div class="collab-history-label">Project link</div>
                        <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="collab-history-value block text-cyan-300 underline">{{ $project->link }}</a>
                    </div>
                @endif
                <div>
                    <div class="collab-history-label">Your offer</div>
                    <div class="collab-history-value">{{ $project->offer_details }}</div>
                </div>
                <div>
                    <div class="collab-history-label">Contact details</div>
                    <div class="collab-history-value">{{ $project->contact_details }}</div>
                </div>
            </div>
            <div class="mt-3 flex flex-wrap justify-between gap-2 border-t border-white/5 pt-3 text-[10px] text-white/45">
                <span>Submitted {{ $project->created_at->format('d M, Y H:i') }}</span>
                <span>{{ $project->paid_at ? 'Fee paid: $' . number_format((float) $project->submission_fee, 5) . ' · ' . $project->paid_at->format('d M, Y H:i') : 'Fee not paid' }}</span>
                <span>{{ in_array($project->status, ['approved', 'rejected'], true) ? 'Reviewed' : 'Last updated' }} {{ $project->updated_at->format('d M, Y H:i') }}</span>
            </div>
        </article>
    @empty
        <div class="collab-history-empty">
            <i class="fa-solid fa-inbox text-2xl opacity-40" aria-hidden="true"></i>
            <p class="mt-2">You have not submitted any collaboration requests yet.</p>
        </div>
    @endforelse

    @if($requests->hasPages())
        <div class="mt-4">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
