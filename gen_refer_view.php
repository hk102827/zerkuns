<?php
$c = array();

// Header
$c[] = "@extends('admin.layout')";
$c[] = "";
$c[] = "@section('content')";
$c[] = "<div class=\"p-4\">";

// Header section
$c[] = "    <div class=\"mb-6\">";
$c[] = "        <div class=\"text-white/70 text-sm uppercase tracking-wider\">Referral History</div>";
$c[] = "        <div class=\"text-3xl font-extrabold mt-1\">All Referrals</div>";
$c[] = "    </div>";

// Stats summary
$c[] = "    <div class=\"grid grid-cols-3 gap-4 mb-6\">";
$refStats = [
    ['Total Referrals', '@totalReferrals', 'text-[#]F53003'],
    ['Total Commission Earned', '@totalCommission', 'text-green-400'],
    ['Unique Referrers', '@uniqueReferrers', 'text-blue-400'],
];
$colors = ['text-[#F53003]', 'text-green-400', 'text-blue-400'];
$vars = [['Total Referrals', '\$totalReferrals'], ['Total Commission Earned (USDT)', '\$totalCommission', ', 2'], ['Unique Referrers', '\$uniqueReferrers']];
$v = $vars;
$c[] = "        <div class=\"bg-white/5 border border-white/10 rounded-2xl p-5 text-center\">";
$c[] = "            <div class=\"text-3xl font-extrabold {$colors[0]}\">{{ number_format({$v[0][1]}) }}</div>";
$c[] = "            <div class=\"text-sm text-white/60 mt-1\">{$v[0][0]}</div>";
$c[] = "        </div>";
$c[] = "        <div class=\"bg-white/5 border border-white/10 rounded-2xl p-5 text-center\">";
$c[] = "            <div class=\"text-3xl font-extrabold {$colors[1]}\">{{ number_format({$v[1][1]}{$v[1][2]}) }}</div>";
$c[] = "            <div class=\"text-sm text-white/60 mt-1\">{$v[1][0]}</div>";
$c[] = "        </div>";
$c[] = "        <div class=\"bg-white/5 border border-white/10 rounded-2xl p-5 text-center\">";
$c[] = "            <div class=\"text-3xl font-extrabold {$colors[2]}\">{{ number_format({$v[2][1]}) }}</div>";
$c[] = "            <div class=\"text-sm text-white/60 mt-1\">{$v[2][0]}</div>";
$c[] = "        </div>";
$c[] = "    </div>";

// Referral history table
$c[] = "    <div class=\"bg-white/5 border border-white/10 rounded-2xl overflow-hidden\">";
$c[] = "        <div class=\"px-5 py-4 border-b border-white/5 flex items-center justify-between\">";
$c[] = "            <div class=\"flex items-center gap-2\">";
$c[] = "                <span>🔗</span>";
$c[] = "                <span class=\"font-bold\">Referral History</span>";
$c[] = "            </div>";
$c[] = "            <span class=\"text-xs text-white/40 bg-white/5 px-2 py-1 rounded-full\">{{ \$referrals->total() }}</span>";
$c[] = "        </div>";

$c[] = "        <div class=\"overflow-x-auto\">";
$c[] = "            <table class=\"w-full text-sm text-left\">";
$c[] = "                <thead>";
$c[] = "                    <tr class=\"text-white/40 text-xs uppercase border-b border-white/5\">";
$c[] = "                        <th class=\"px-5 py-3\">#</th>";
$c[] = "                        <th class=\"px-2 py-3\">Referrer</th>";
$c[] = "                        <th class=\"px-2 py-3\">Referrer Email</th>";
$c[] = "                        <th class=\"px-2 py-3\">Referred User</th>";
$c[] = "                        <th class=\"px-2 py-3\">Referred Email</th>";
$c[] = "                        <th class=\"px-2 py-3 text-right\">Commission</th>";
$c[] = "                        <th class=\"px-5 py-3 text-right\">Date</th>";
$c[] = "                    </tr>";
$c[] = "                </thead>";
$c[] = "                <tbody>";

$c[] = "                    @forelse(\$referrals as \$i => \$r)";
$c[] = "                    <tr class=\"border-t border-white/5 hover:bg-white/5\">";
$c[] = "                        <td class=\"px-5 py-3 text-white/40\">{{ \$referrals->firstItem() + \$i }}</td>";
$c[] = "                        <td class=\"px-2 py-3 font-medium\">{{ \$r->user->name ?? 'N/A' }}</td>";
$c[] = "                        <td class=\"px-2 py-3 text-white/50\">{{ \$r->user->email ?? 'N/A' }}</td>";
$c[] = "                        <td class=\"px-2 py-3 font-medium\">{{ \$r->referredUser->name ?? 'N/A' }}</td>";
$c[] = "                        <td class=\"px-2 py-3 text-white/50\">{{ \$r->referredUser->email ?? 'N/A' }}</td>";
$c[] = "                        <td class=\"px-2 py-3 text-[#F53003] text-right font-semibold\">{{ number_format(\$r->commission, 2) }}</td>";
$c[] = "                        <td class=\"px-5 py-3 text-white/40 text-right text-xs\">{{ \$r->created_at->format('d M, Y h:i A') }}</td>";
$c[] = "                    </tr>";
$c[] = "                    @empty";
$c[] = "                    <tr><td colspan=\"7\" class=\"px-5 py-10 text-center text-white/30\">No referral history found.</td></tr>";
$c[] = "                    @endforelse";

$c[] = "                </tbody>";
$c[] = "            </table>";
$c[] = "        </div>";

// Pagination
$c[] = "        <div class=\"px-5 py-3 border-t border-white/5\">";
$c[] = "            <div class=\"flex items-center justify-between\">";
$c[] = "                <div class=\"text-xs text-white/40\">Showing {{ \$referrals->firstItem() ?? 0 }} to {{ \$referrals->lastItem() ?? 0 }} of {{ \$referrals->total() }} entries</div>";
$c[] = "                <div class=\"flex gap-1\">";
$c[] = "                    @if(\$referrals->onFirstPage())";
$c[] = "                    <span class=\"text-xs bg-white/5 text-white/30 px-3 py-1.5 rounded\">Prev</span>";
$c[] = "                    @else";
$c[] = "                    <a href=\"{{ \$referrals->previousPageUrl() }}\" class=\"text-xs bg-white/5 hover:bg-white/10 text-white/70 px-3 py-1.5 rounded\">Prev</a>";
$c[] = "                    @endif";
$c[] = "                    @if(\$referrals->hasMorePages())";
$c[] = "                    <a href=\"{{ \$referrals->nextPageUrl() }}\" class=\"text-xs bg-white/5 hover:bg-white/10 text-white/70 px-3 py-1.5 rounded\">Next</a>";
$c[] = "                    @else";
$c[] = "                    <span class=\"text-xs bg-white/5 text-white/30 px-3 py-1.5 rounded\">Next</span>";
$c[] = "                    @endif";
$c[] = "                </div>";
$c[] = "            </div>";
$c[] = "        </div>";

$c[] = "    </div>";

// Footer
$c[] = "    <div class=\"mt-8 text-xs text-white/30 text-center pb-2 border-t border-white/5 pt-6\">";
$c[] = "        Admin Panel &mdash; Referral History";
$c[] = "    </div>";

$c[] = "</div>";
$c[] = "@endsection";

$content = implode("\n", $c);
file_put_contents('C:\xampp\htdocs\newhamster\resources\views\admin\referral-history.blade.php', $content);
echo "Referral history view created successfully!\n";
echo "Size: " . filesize('C:\xampp\htdocs\newhamster\resources\views\admin\referral-history.blade.php') . " bytes\n";
