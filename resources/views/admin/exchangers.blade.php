@extends('admin.layout')

@section('title', 'Verified Exchangers')
@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div><div class="text-white/70 text-sm uppercase tracking-wider">Verified Exchangers</div><div class="text-3xl font-extrabold mt-1">Verified Exchanger History</div></div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-white/50 hover:text-white flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl hover:bg-white/10 transition-colors"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-cyan-400">{{ number_format($totalExchangers) }}</div><div class="text-sm text-white/60 mt-1">Total Verified Exchangers</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-green-400">{{ number_format($totalApprovedApplications) }}</div><div class="text-sm text-white/60 mt-1">Approved Requests</div></div>
        <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center"><div class="text-3xl font-extrabold text-yellow-400">${{ number_format($totalFees, 5) }}</div><div class="text-sm text-white/60 mt-1">Total Paid by Verified Exchangers</div></div>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between"><div class="flex items-center gap-2"><i class="fas fa-user-shield text-cyan-400"></i><span class="font-bold">Exchanger Details</span></div><span class="text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full">{{ $exchangers->total() }} total</span></div>
        <div class="p-4"><form method="GET" action="{{ route('admin.verified-exchangers') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-[220px]"><label class="block text-xs text-white/40 uppercase tracking-wider mb-1">Search</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or CNIC..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:border-[#F53003]/50"></div>
            <button type="submit" class="bg-[#F53003] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#d92a02] transition-colors"><i class="fas fa-filter mr-1"></i> Filter</button>
            @if(request('search'))<a href="{{ route('admin.verified-exchangers') }}" class="text-white/50 hover:text-white text-sm px-4 py-2.5">Clear</a>@endif
        </form></div>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead><tr class="text-white/40 text-xs uppercase border-t border-white/5"><th class="px-5 py-3">#</th><th class="px-2 py-3">Applicant</th><th class="px-2 py-3">Phone</th><th class="px-2 py-3">CNIC</th><th class="px-2 py-3">Address</th><th class="px-2 py-3">Experience</th><th class="px-2 py-3">Availability</th><th class="px-2 py-3 text-center">Status</th><th class="px-2 py-3 text-right">Fee</th><th class="px-5 py-3 text-right">Submitted</th></tr></thead><tbody>
            @forelse($exchangers as $i => $exchanger)
                <tr class="border-t border-white/5 hover:bg-white/5 transition-colors align-top"><td class="px-5 py-3 text-white/40">{{ $exchangers->firstItem() + $i }}</td><td class="px-2 py-3"><div class="flex items-center gap-2">@if($exchanger->profile_image)<a href="{{ asset('storage/' . $exchanger->profile_image) }}" target="_blank" rel="noopener"><img src="{{ asset('storage/' . $exchanger->profile_image) }}" alt="{{ $exchanger->full_name }}" class="h-9 w-9 rounded-full object-cover"></a>@endif<div><div class="font-medium text-white">{{ $exchanger->full_name }}</div><div class="text-xs text-white/45">{{ $exchanger->user->email ?? 'N/A' }}</div><div class="break-all font-mono text-[10px] text-white/35">ZRK Address: {{ $exchanger->user->zrk_address ?? 'N/A' }}</div></div></div></td><td class="px-2 py-3 text-white/60">{{ $exchanger->phone }}</td><td class="px-2 py-3 text-white/60"><div>{{ $exchanger->cnic_number ?: 'N/A' }}</div>@if($exchanger->cnic_front_image || $exchanger->cnic_image)<a href="{{ route('admin.exchanger-requests.documents.show', [$exchanger, 'cnic-front']) }}" target="_blank" rel="noopener" class="mt-1 inline-block text-xs text-cyan-300 hover:text-cyan-200"><i class="fas fa-image mr-1"></i>View front</a>@endif @if($exchanger->cnic_back_image)<a href="{{ route('admin.exchanger-requests.documents.show', [$exchanger, 'cnic-back']) }}" target="_blank" rel="noopener" class="mt-1 inline-block text-xs text-cyan-300 hover:text-cyan-200"><i class="fas fa-image mr-1"></i>View back</a>@endif @if($exchanger->selfie_with_cnic_image)<a href="{{ route('admin.exchanger-requests.documents.show', [$exchanger, 'selfie-with-cnic']) }}" target="_blank" rel="noopener" class="mt-1 inline-block text-xs text-cyan-300 hover:text-cyan-200"><i class="fas fa-user-check mr-1"></i>View selfie</a>@endif</td><td class="px-2 py-3 max-w-[180px] text-white/50">{{ $exchanger->address ?: 'N/A' }}</td><td class="px-2 py-3 max-w-[220px] text-white/50">{{ $exchanger->experience }}</td><td class="px-2 py-3 text-center"><span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $exchanger->status === 'approved' ? 'bg-green-400/15 text-green-300' : ($exchanger->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-orange-400/15 text-orange-300') }}">{{ str_replace('_', ' ', ucfirst($exchanger->status)) }}</span></td><td class="px-2 py-3 text-green-400 text-right font-semibold">${{ number_format($exchanger->fee_paid, 5) }}</td><td class="px-5 py-3 text-white/40 text-right text-xs">{{ $exchanger->submitted_at?->format('d M, Y H:i') }}</td></tr>
            @empty
                <tr><td colspan="10" class="px-5 py-8 text-center text-white/30">No paid exchanger applications found.</td></tr>
            @endforelse
        </tbody></table></div>
        @if($exchangers->hasPages())<div class="px-5 py-4 border-t border-white/5">{{ $exchangers->links() }}</div>@endif
    </div>
    <div class="mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6">Admin Panel &mdash; Exchangers</div>
@endsection
