@extends('admin.layout')

@section('title', 'Collaboration Request Details')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="text-xs font-bold uppercase tracking-wider text-white/50">Paid Collaboration · Request #{{ $project->id }}</div>
        <h1 class="mt-1 text-3xl font-extrabold">Request Details</h1>
    </div>
    <a href="{{ route('admin.collab-requests') }}" class="flex items-center gap-2 rounded-xl bg-white/5 px-4 py-2.5 text-sm font-semibold text-white/65 hover:bg-white/10"><i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Requests</a>
</div>

@if($errors->any())<div class="mb-4 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm text-red-300">{{ $errors->first() }}</div>@endif

<div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
    <section class="space-y-4 xl:col-span-2">
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-white/10 pb-4">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-cyan-200/60">Project title</div>
                    <h2 class="mt-1 text-2xl font-bold text-white">{{ $project->title }}</h2>
                    <div class="mt-2 text-sm text-white/55">{{ $project->platform ?: 'Platform not specified' }}</div>
                </div>
                <span class="rounded-full bg-amber-400/10 px-3 py-1.5 text-xs font-bold text-amber-200">Awaiting decision</span>
            </div>
            <div class="mt-5 space-y-5">
                <div><h3 class="text-xs font-bold uppercase tracking-wider text-white/45">Project link</h3>@if($project->link)<a class="mt-1 inline-block break-all text-sm text-cyan-300 underline" href="{{ $project->link }}" target="_blank" rel="noopener noreferrer">{{ $project->link }}</a>@else<p class="mt-1 text-sm text-white/60">No project link provided.</p>@endif</div>
                <div><h3 class="text-xs font-bold uppercase tracking-wider text-white/45">Description</h3><p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-white/75">{{ $project->description }}</p></div>
                <div><h3 class="text-xs font-bold uppercase tracking-wider text-white/45">Offer details and terms</h3><p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-white/75">{{ $project->offer_details ?: 'No offer details provided.' }}</p></div>
                <div><h3 class="text-xs font-bold uppercase tracking-wider text-white/45">Contact details</h3><p class="mt-1 whitespace-pre-line break-words text-sm text-white/75">{{ $project->contact_details ?: 'No contact details provided.' }}</p></div>
            </div>
        </article>
    </section>

    <aside class="space-y-4">
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <h2 class="font-bold">Requester</h2>
            <div class="mt-3 text-sm font-semibold text-white">{{ $project->user->name ?? 'Deleted user' }}</div>
            <div class="mt-1 break-all text-xs text-white/55">{{ $project->user->email ?? 'N/A' }}</div>
            <div class="mt-1 break-all font-mono text-xs text-white/45">ZRK Address: {{ $project->user->zrk_address ?? 'N/A' }}</div>
            <div class="mt-4 border-t border-white/10 pt-3 text-xs text-white/55">Submitted {{ $project->created_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
        </article>
        <article class="rounded-2xl border border-green-400/15 bg-green-400/5 p-5">
            <h2 class="font-bold">Payment</h2>
            <div class="mt-3 text-2xl font-extrabold text-green-300">${{ number_format((float) $project->submission_fee, 5) }}</div>
            <div class="mt-1 text-xs text-white/55">Paid {{ $project->paid_at?->format('d M Y, H:i') ?? 'N/A' }}</div>
            @if($payment)
                <div class="mt-3 border-t border-white/10 pt-3 text-xs text-white/65">
                    <div>{{ $payment->coin }} · {{ $payment->network ?: 'Network not specified' }}</div>
                    <div class="mt-1 break-all">Transaction: {{ $payment->tx_hash ?: 'Not provided' }}</div>
                    <div class="mt-1">Payment status: {{ ucfirst($payment->status) }}</div>
                </div>
            @endif
        </article>
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-1">
            <form method="POST" action="{{ route('admin.collab-requests.update', $project) }}" onsubmit="return confirm('Approve this paid collaboration request?')">
                @csrf @method('PATCH')<input type="hidden" name="status" value="approved">
                <button class="w-full rounded-xl bg-green-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-green-400"><i class="fas fa-check mr-1"></i> Approve Request</button>
            </form>
            <form method="POST" action="{{ route('admin.collab-requests.update', $project) }}" onsubmit="return confirm('Reject this paid collaboration request?')">
                @csrf @method('PATCH')<input type="hidden" name="status" value="rejected">
                <button class="w-full rounded-xl border border-red-400/20 bg-red-400/10 px-5 py-3 text-sm font-bold text-red-200 hover:bg-red-400/20"><i class="fas fa-xmark mr-1"></i> Reject Request</button>
            </form>
        </div>
    </aside>
</div>
@endsection
