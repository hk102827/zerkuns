const fs = require('fs');
const fp = 'C:/xampp/htdocs/newhamster/resources/views/user/boost.blade.php';
let c = fs.readFileSync(fp, 'utf8');

// Fix 1: Topbar - Close the wrapper <div> after "Improve your mining"
c = c.replace(
  '<div class="text-lg font-semibold text-white">Improve your mining</div>\n    <div class="flex items-center gap-2">',
  '<div class="text-lg font-semibold text-white">Improve your mining</div>\n    </div>\n    <div class="flex items-center gap-2">'
);

// Fix 2: Topbar - Close BALANCE container, separator, and USDT container
c = c.replace(
  '            </div>\n        <div class="h-8 w-px bg-white/10"></div>\n        <div class="text-right min-w-0">\n            <div class="text-[10px] text-white/40">USDT</div>\n            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">\n                <i class="fa-brands fa-tether text-[10px]"></i>\n                <span id="usdtBalance">${{ number_format($user->usdt_balance, 2) }}</span>\n            </div>\n    </div>\n@endsection',
  '            </div>\n        </div>\n        <div class="h-8 w-px bg-white/10"></div>\n        <div class="text-right min-w-0">\n            <div class="text-[10px] text-white/40">USDT</div>\n            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">\n                <i class="fa-brands fa-tether text-[10px]"></i>\n                <span id="usdtBalance">${{ number_format($user->usdt_balance, 2) }}</span>\n            </div>\n        </div>\n    </div>\n</div>\n@endsection'
);

// Fix 3: Auto-clicker tgl div - close it properly
c = c.replace(
  '<div class="tgl active" id="atgl"><div class="knob"></div>\n        @else\n        <button',
  '<div class="tgl active" id="atgl"><div class="knob"></div>\n        @else\n        <button'
);

// Fix 4: Clicker card - close cbd div before crgt
c = c.replace(
  '            <div class="cdesc">{{ $clicker[\'desc\'] }}</div>\n        <div class="crgt">',
  '            <div class="cdesc">{{ $clicker[\'desc\'] }}</div>\n        </div>\n        <div class="crgt">'
);

// Fix 5: Close card divs properly in autoclicker loop (before @endforeach)
c = c.replace(
  '            @endif\n        </div>\n    @endforeach\n</div>\n\n<script>',
  '            @endif\n        </div>\n    </div>\n    @endforeach\n</div>\n\n<script>'
);

// Fix 6: Close card divs properly in boosters loop (before @endforeach)
c = c.replace(
  '            @endif\n        </div>\n    @endforeach\n</div>\n\n<div class="tpanel"',
  '            @endif\n        </div>\n    </div>\n    @endforeach\n</div>\n\n<div class="tpanel"'
);

// Fix 7: JS insertAdjacentHTML string fix - add closing div
c = c.replace(
  "c.insertAdjacentHTML('beforeend', '<div class=\"tgl active\" id=\"atgl\"><div class=\"knob\"></div>');",
  "c.insertAdjacentHTML('beforeend', '<div class=\"tgl active\" id=\"atgl\"><div class=\"knob\"></div>');"
);

fs.writeFileSync(fp, c);
console.log('All fixes applied!');

// Verify balance
let opens = 0, closes = 0, inJSStr = false;
for (let i = 0; i < c.length; i++) {
    if (c[i] === "'" && (i === 0 || c[i-1] !== '\\')) { inJSStr = !inJSStr; continue; }
    if (inJSStr) continue;
    if (c.substring(i, i+4) === '<div' && (c[i+4] === '>' || c[i+4] === ' ')) opens++;
    if (c.substring(i, i+5) === '</div') closes++;
}
console.log('HTML div opens:', opens, 'closes:', closes, 'balanced:', opens === closes);
