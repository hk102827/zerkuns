const fs = require('fs');
const filePath = 'C:/xampp/htdocs/newhamster/resources/views/user/boost.blade.php';
let content = fs.readFileSync(filePath, 'utf8');

// Fix 1: Close the wrapping <div> in topbar section
let lines = content.split('\n');

// Find the problematic section and rebuild it
let result = [];
let inTopbar = false;
let topbarLines = [];
let inContent = false;

for (let i = 0; i < lines.length; i++) {
    let line = lines[i];
    
    if (line.trim().includes("@section('topbar')")) {
        inTopbar = true;
        topbarLines = [line];
        continue;
    }
    
    if (inTopbar) {
        topbarLines.push(line);
        if (line.trim().includes('@endsection')) {
            inTopbar = false;
            // Process topbar to fix nesting
            // The correct structure should be:
            // div.flex.items-center.justify-between.w-full
            //   div (left side - title)
            //     div.text-xs "Boost"
            //     div.text-lg "Improve..."
            //   /div
            //   div.flex.items-center.gap-2 (right side - balances)
            //     div.text-right.min-w-0 (BALANCE)
            //       div.text-[10px]
            //       div.text-xs
            //     /div
            //     div.h-8.w-px (separator)
            //     div.text-right.min-w-0 (USDT)
            //       div.text-[10px]
            //       div.text-xs
            //     /div
            //   /div
            // /div
            
            // We'll reconstruct with proper nesting using simple string approach
            result.push("@section('topbar')");
            result.push('<div class="flex items-center justify-between w-full">');
            result.push('    <div>');
            result.push('        <div class="text-xs text-white/60">Boost</div>');
            result.push('        <div class="text-lg font-semibold text-white">Improve your mining</div>');
            result.push('    </div>');
            result.push('    <div class="flex items-center gap-2">');
            result.push('        <div class="text-right min-w-0">');
            result.push('            <div class="text-[10px] text-white/40">BALANCE</div>');
            result.push('            <div class="text-xs font-semibold text-yellow-400 flex items-center gap-1 justify-end">');
            result.push('                <i class="fa-solid fa-coins text-[10px]"></i>');
            result.push('                <span id="userPoints">{{ number_format($user->points ?? 0) }}</span>');
            result.push('            </div>');
            result.push('        </div>');
            result.push('        <div class="h-8 w-px bg-white/10"></div>');
            result.push('        <div class="text-right min-w-0">');
            result.push('            <div class="text-[10px] text-white/40">USDT</div>');
            result.push('            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">');
            result.push('                <i class="fa-brands fa-tether text-[10px]"></i>');
            result.push('                <span id="usdtBalance">${{ number_format($user->usdt_balance, 2) }}</span>');
            result.push('            </div>');
            result.push('        </div>');
            result.push('    </div>');
            result.push('</div>');
            result.push('@endsection');
            continue;
        }
        // Skip old topbar lines - we rebuild them
        continue;
    }
    
    result.push(line);
}

fs.writeFileSync('resources/views/user/boost.blade.php', result.join('\n'));
console.log('Fixed topbar section');
