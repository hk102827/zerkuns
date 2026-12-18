@extends('admin.layout')

@section('title', 'Manage User Account')
@section('content')
<div class="space-y-6">
	<div class="flex flex-wrap items-start justify-between gap-4">
		<div><div class="break-all font-mono text-white/70 text-sm uppercase tracking-wider">User Management · ZRK Address {{ $user->zrk_address }}</div><h1 class="text-3xl font-extrabold mt-1">Manage User Account</h1><p class="text-white/50 mt-1">{{ $user->name }} · {{ $user->email }}</p></div>
		<div class="flex gap-2"><a href="{{ route('admin.users.show', $user) }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold">View details</a><a href="{{ route('admin.users') }}" class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold">All users</a></div>
	</div>
	@if(session('success'))<div class="rounded-xl border border-green-400/30 bg-green-400/10 px-4 py-3 text-sm text-green-300">{{ session('success') }}</div>@endif
	@if($errors->any())<div class="rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300">{{ $errors->first() }}</div>@endif

	<section class="rounded-2xl border border-white/10 bg-white/5 p-5 sm:p-6">
		<h2 class="text-lg font-bold">Account details &amp; full account controls</h2>
		<p class="mt-1 text-xs text-white/45">Edit identity, verification, balances, mining, referrals, and streak values. Password is optional; leave blank to keep it unchanged.</p>
		<form method="POST" action="{{ route('admin.users.account.update', $user) }}" class="mt-5 space-y-5">
			@csrf
			@method('PUT')
			<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
				<div><label for="user-name" class="mb-1 block text-xs font-semibold text-white/65">Name</label><input id="user-name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"></div>
				<div><label for="user-email" class="mb-1 block text-xs font-semibold text-white/65">Email</label><input id="user-email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"></div>
				<div><label for="referral-code" class="mb-1 block text-xs font-semibold text-white/65">Referral code</label><input id="referral-code" name="referral_code" value="{{ old('referral_code', $user->referral_code) }}" maxlength="20" class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"></div>
				<div><label for="email-verified" class="mb-1 block text-xs font-semibold text-white/65">Email verification</label><select id="email-verified" name="email_verified" required class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"><option value="1" @selected((string) old('email_verified', $user->email_verified_at ? '1' : '0') === '1')>Verified</option><option value="0" @selected((string) old('email_verified', $user->email_verified_at ? '1' : '0') === '0')>Not verified</option></select></div>
			</div>

			<div class="border-t border-white/10 pt-5">
				<h3 class="mb-3 text-sm font-bold text-white">Set a new password</h3>
				<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
					<div><label for="new-password" class="mb-1 block text-xs font-semibold text-white/65">New password</label><input id="new-password" name="new_password" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"></div>
					<div><label for="new-password-confirmation" class="mb-1 block text-xs font-semibold text-white/65">Confirm new password</label><input id="new-password-confirmation" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white"></div>
				</div>
			</div>
			<div class="flex justify-end"><button type="submit" class="rounded-xl bg-[#F53003] px-5 py-3 text-sm font-bold text-white"><i class="fas fa-floppy-disk mr-1" aria-hidden="true"></i> Save account changes</button></div>
		</form>
	</section>

	<section class="rounded-2xl border {{ $user->is_active ? 'border-green-400/20' : 'border-red-400/20' }} bg-white/5 p-5 sm:p-6">
		<div class="flex flex-wrap items-center justify-between gap-3">
			<div><h2 class="text-lg font-bold">Account access</h2><p class="mt-1 text-xs text-white/50">Status: <span class="font-bold {{ $user->is_active ? 'text-green-300' : 'text-red-300' }}">{{ $user->is_active ? 'Active' : 'Suspended' }}</span></p>
				@if(!$user->is_active)<p class="mt-1 text-xs text-white/45">{{ $user->suspension_reason ?: 'No suspension reason recorded.' }} @if($user->suspended_at)· {{ $user->suspended_at->format('d M Y, H:i') }}@endif</p>@endif
			</div>
			<form method="POST" action="{{ route('admin.users.status.update', $user) }}" class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-end">
				@csrf
				@method('PATCH')
				<input type="hidden" name="is_active" value="{{ $user->is_active ? '0' : '1' }}">
				@if($user->is_active)<div class="min-w-[220px]"><label for="suspension-reason" class="mb-1 block text-xs font-semibold text-white/60">Suspension reason (optional)</label><input id="suspension-reason" name="reason" maxlength="255" placeholder="Reason for suspension" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-2.5 text-sm text-white"></div>@endif
				<button type="submit" onclick="return confirm('{{ $user->is_active ? 'Suspend this account? The user will be logged out and blocked from signing in.' : 'Reactivate this account?' }}')" class="rounded-xl {{ $user->is_active ? 'bg-red-500 hover:bg-red-400' : 'bg-green-500 hover:bg-green-400' }} px-5 py-2.5 text-sm font-bold text-slate-950">{{ $user->is_active ? 'Suspend account' : 'Activate account' }}</button>
			</form>
		</div>
	</section>

	<section class="rounded-2xl border border-white/10 bg-white/5 p-5 sm:p-6">
		<h2 class="text-lg font-bold">Quick ZRK adjustment</h2>
					<div class="mt-2 text-xs text-white/50">Current dashboard balance: <strong class="text-yellow-300">@zrk(\App\Http\Controllers\User\MinerController::dashboardBalanceForUser($user)) ZRK</strong></div>
		<form method="POST" action="{{ route('admin.users.points', $user) }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 sm:items-end">
			@csrf
			<div><label class="mb-1 block text-xs font-semibold text-white/65" for="action">Action</label><select id="action" name="action" required class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white"><option value="add">Add ZRK</option><option value="subtract">Subtract ZRK</option></select></div>
			<div><label class="mb-1 block text-xs font-semibold text-white/65" for="amount">Amount</label><input id="amount" name="amount" type="number" min="1" required class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white"></div>
			<div><label class="mb-1 block text-xs font-semibold text-white/65" for="reason">Reason (optional)</label><input id="reason" name="reason" maxlength="255" placeholder="Manual adjustment" class="w-full rounded-xl border border-white/10 bg-black/20 px-3 py-3 text-sm text-white"></div>
			<button type="submit" class="rounded-xl bg-yellow-500 px-5 py-3 text-sm font-bold text-slate-950">Adjust ZRK</button>
		</form>
	</section>
</div>
@endsection
