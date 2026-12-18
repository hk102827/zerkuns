@extends('admin.layout')

@section('title', 'Exchanger Requests')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="text-white/70 text-sm uppercase tracking-wider">Review Queue</div>
            <h1 class="text-3xl font-extrabold mt-1">Exchanger Requests</h1>
        </div>
        <a href="{{ route('admin.verified-exchangers') }}" class="text-sm text-white/60 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors">
            <i class="fas fa-user-shield" aria-hidden="true"></i> Approved Exchangers
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-400/20 bg-green-400/10 p-3 text-sm text-green-300"><i class="fas fa-circle-check mr-1" aria-hidden="true"></i>{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-400/20 bg-red-400/10 p-3 text-sm text-red-300"><i class="fas fa-circle-exclamation mr-1" aria-hidden="true"></i>{{ $errors->first() }}</div>
    @endif

    <div class="mb-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="text-3xl font-extrabold text-orange-300">{{ number_format($pendingRequestCount) }}</div>
            <div class="mt-1 text-sm text-white/60">Pending paid requests</div>
        </article>
        <article class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="text-3xl font-extrabold text-green-300">${{ number_format((float) $totalRevenue, 5) }}</div>
            <div class="mt-1 text-sm text-white/60">Exchanger Request Revenue</div>
        </article>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <div class="flex items-center justify-between gap-3 border-b border-white/5 px-5 py-4">
            <div class="flex items-center gap-2"><i class="fas fa-clipboard-check text-cyan-300" aria-hidden="true"></i><h2 class="font-bold">Applications awaiting review</h2></div>
            <span class="shrink-0 rounded-full bg-white/5 px-2 py-1 text-xs text-white/50">{{ $requests->total() }} total</span>
        </div>
        <form method="GET" action="{{ route('admin.exchanger-requests') }}" class="flex flex-wrap items-end gap-3 p-4">
            <div class="min-w-[220px] flex-1">
                <label for="exchanger-request-search" class="mb-1 block text-xs uppercase tracking-wider text-white/45">Search request</label>
                <input id="exchanger-request-search" type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone, CNIC or transaction hash..." class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-white/30 focus:border-cyan-400/50 focus:outline-none">
            </div>
            <button type="submit" class="rounded-xl bg-[#F53003] px-5 py-2.5 text-sm font-semibold text-white"><i class="fas fa-search mr-1" aria-hidden="true"></i> Search</button>
            @if(request('search'))<a href="{{ route('admin.exchanger-requests') }}" class="px-3 py-2.5 text-sm text-white/55 hover:text-white">Clear</a>@endif
        </form>

        <div class="space-y-4 p-4 sm:p-5">
            @forelse($requests as $application)
                <article class="overflow-hidden rounded-2xl border border-white/10 bg-black/10">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-white/5 p-4 sm:p-5">
                        <div class="flex min-w-0 items-center gap-3">
                            @if($application->profile_image)
                                <a href="{{ asset('storage/' . $application->profile_image) }}" target="_blank" rel="noopener noreferrer" aria-label="Open profile photo">
                                    <img src="{{ asset('storage/' . $application->profile_image) }}" alt="{{ $application->full_name }}" class="h-14 w-14 rounded-full border border-cyan-400/25 object-cover">
                                </a>
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-cyan-400/10 text-cyan-300"><i class="fas fa-user text-xl" aria-hidden="true"></i></div>
                            @endif
                            <div class="min-w-0">
                                <h2 class="break-words text-base font-bold text-white">{{ $application->full_name }}</h2>
                                <div class="mt-1 break-all text-xs text-white/55">Account: {{ $application->user->name ?? 'Unknown user' }} · ZRK Address: {{ $application->user->zrk_address ?? 'N/A' }}</div>
                                <div class="break-all text-xs text-white/45">{{ $application->user->email ?? 'No account email' }}</div>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <div class="text-lg font-extrabold text-green-300">${{ number_format((float) $application->fee_paid, 5) }}</div>
                            <div class="text-xs text-white/45">Registration fee · {{ $application->submitted_at?->format('d M Y, H:i') ?? 'Submission date unavailable' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3 sm:p-5">
                        <div class="space-y-3">
                            <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Phone / WhatsApp</div><div class="mt-1 break-all text-sm text-white/80">{{ $application->phone }}</div></div>
                            <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">CNIC number</div><div class="mt-1 text-sm text-white/80">{{ $application->cnic_number ?: 'Not provided' }}</div></div>
                            <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Address</div><div class="mt-1 whitespace-pre-line break-words text-sm text-white/75">{{ $application->address ?: 'Not provided' }}</div></div>
                        </div>
                        <div class="space-y-3">
                            <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Exchange experience</div><div class="mt-1 whitespace-pre-line break-words text-sm text-white/75">{{ $application->experience ?: 'Not provided' }}</div></div>
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Identity documents</div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @if($application->cnic_front_image || $application->cnic_image)
                                        <a href="{{ route('admin.exchanger-requests.documents.show', [$application, 'cnic-front']) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-cyan-400/10 px-3 py-2 text-xs font-semibold text-cyan-200 hover:bg-cyan-400/20"><i class="fas fa-image mr-1" aria-hidden="true"></i>CNIC front</a>
                                    @endif
                                    @if($application->cnic_back_image)
                                        <a href="{{ route('admin.exchanger-requests.documents.show', [$application, 'cnic-back']) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-cyan-400/10 px-3 py-2 text-xs font-semibold text-cyan-200 hover:bg-cyan-400/20"><i class="fas fa-image mr-1" aria-hidden="true"></i>CNIC back</a>
                                    @endif
                                    @if($application->selfie_with_cnic_image)
                                        <a href="{{ route('admin.exchanger-requests.documents.show', [$application, 'selfie-with-cnic']) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-cyan-400/10 px-3 py-2 text-xs font-semibold text-cyan-200 hover:bg-cyan-400/20"><i class="fas fa-user-check mr-1" aria-hidden="true"></i>Selfie with CNIC</a>
                                    @endif
                                    @if(!$application->cnic_front_image && !$application->cnic_back_image && !$application->cnic_image && !$application->selfie_with_cnic_image)
                                        <span class="text-xs text-white/45">No CNIC images attached</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Payment details</div>
                                @if($application->payment)
                                    <div class="mt-1 text-sm text-white/75">{{ $application->payment->coin }} · {{ $application->payment->network ?: 'Network not specified' }}</div>
                                    <div class="text-xs text-white/55">Paid amount: {{ number_format((float) $application->payment->amount, 8) }} {{ $application->payment->coin }} (${{ number_format((float) $application->payment->usd_amount, 5) }})</div>
                                    <div class="mt-1 break-all text-xs text-white/55">Transaction hash: {{ $application->payment->tx_hash ?: 'Not provided' }}</div>
                                    <div class="mt-1 break-all text-[10px] text-white/40">Payment status: {{ ucfirst($application->payment->status) }}</div>
                                @else
                                    <div class="mt-1 text-sm text-white/50">No linked payment record found.</div>
                                @endif
                            </div>
                            @if($application->payment?->wallet_address)
                                <div><div class="text-[10px] font-bold uppercase tracking-wider text-white/40">Payment wallet</div><div class="mt-1 break-all text-xs text-white/55">{{ $application->payment->wallet_address }}</div></div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-white/5 bg-white/[0.02] p-4 sm:flex-row sm:justify-end sm:p-5">
                        <form method="POST" action="{{ route('admin.exchanger-requests.update', $application) }}" onsubmit="return confirm('Reject this exchanger request?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="w-full rounded-xl border border-red-400/25 bg-red-400/10 px-5 py-2.5 text-sm font-bold text-red-200 hover:bg-red-400/20 sm:w-auto"><i class="fas fa-xmark mr-1" aria-hidden="true"></i> Reject</button>
                        </form>
                        <form method="POST" action="{{ route('admin.exchanger-requests.update', $application) }}" onsubmit="return confirm('Approve this request and enable exchanger access?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="w-full rounded-xl bg-green-500 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-green-400 sm:w-auto"><i class="fas fa-check mr-1" aria-hidden="true"></i> Approve</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-white/10 bg-black/10 px-4 py-10 text-center">
                    <i class="fas fa-clipboard-check text-2xl text-cyan-300" aria-hidden="true"></i>
                    <p class="mt-3 text-sm font-semibold text-white/75">No pending exchanger requests</p>
                    <p class="mt-1 text-xs text-white/45">Paid applications awaiting review will appear here.</p>
                </div>
            @endforelse
        </div>

        @if($requests->hasPages())<div class="border-t border-white/5 px-5 py-4">{{ $requests->links() }}</div>@endif
    </section>
@endsection
