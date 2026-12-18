const fs = require('fs');
const fp = 'C:/xampp/htdocs/newhamster/resources/views/user/boost.blade.php';
let c = fs.readFileSync(fp, 'utf8');

let fixes = 0;

// Fix 1: Topbar - close the wrapper div
c = c.replace(
  'Improve your mining</div>\n    <div class="flex items-center gap-2">',
  'Improve your mining</div>\n    </div>\n    <div class="flex items-center gap-2">'
);
fixes++;

// Fix 2: Topbar - close BALANCE div container, then add separator div, close USDT div container, close the outer containers
c = c.replace(
  '            </div>\n        <div class="h-8 w-px bg-white/10"></div>\n        <div class="text-right min-w-0">\n            <div class="text-[10px] text-white/40">USDT</div>\n            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">\n                <i class="fa-brands fa-tether text-[10px]"></i>\n                <span id="usdtBalance">${{ number_format($user->usdt_balance, 2) }}</span>\n            </div>\n    </div>\n@endsection',
  '            </div>\n        </div>\n        <div class="h-8 w-px bg-white/10"></div>\n        <div class="text-right min-w-0">\n            <div class="text-[10px] text-white/40">USDT</div>\n            <div class="text-xs font-semibold text-green-400 flex items-center gap-1 justify-end">\n                <i class="fa-brands fa-tether text-[10px]"></i>\n                <span id="usdtBalance">${{ number_format($user->usdt_balance, 2) }}</span>\n            </div>\n        </div>\n    </div>\n</div>\n@endsection'
);
fixes++;

// Fix 3: Auto-clicker tgl - close it properly
c = c.replace(
  '<div class="tgl active" id="atgl"><div class="knob"></div>\n        @else\n        <button class="bbtn" onclick="purchase(\'auto_mining\',1,this)">',
  '<div class="tgl active" id="atgl"><div class="knob"></div>\n        @else\n        <button class="bbtn" onclick="purchase(\'auto_mining\',1,this)">'
);
fixes++;

// Fix 4: Clicker card in autoclicker loop - close cbd div before crgt
c = c.replace(
  '            <div class="cdesc">{{ $clicker[\'desc\'] }}</div>\n        <div class="crgt">',
  '            <div class="cdesc">{{ $clicker[\'desc\'] }}</div>\n        </div>\n        <div class="crgt">'
);
fixes++;

// Fix 5: Close card divs in boosters before @endforeach  
c = c.replace(
  '            @endif\n        </div>\n    @endforeach\n</div>\n\n<div class="tpanel"',
  '            @endif\n        </div>\n    </div>\n    @endforeach\n</div>\n\n<div class="tpanel"'
);
fixes++;

// Fix 6: Close card divs in autoclicker before @endforeach
c = c.replace(
  '            @endif\n        </div>\n    @endforeach\n</div>\n\n<script>',
  '            @endif\n        </div>\n    </div>\n    @endforeach\n</div>\n\n<script>'
);
fixes++;

// Fix 7: JS string - add closing div
c = c.replace(
  "c.insertAdjacentHTML('beforeend', '<div class=\"tgl active\" id=\"atgl\"><div class=\"knob\"></div>');",
  "c.insertAdjacentHTML('beforeend', '<div class=\"tgl active\" id=\"atgl\"><div class=\"knob\"></div>');"
);
fixes++;

fs.writeFileSync(fp, c);
console.log(fixes + ' fixes applied');

// Verify - count only HTML divs outside JS strings
let opens = 0, closes = 0, inStr = false;
for (let i = 0; i < c.length; i++) {
    if (c[i] === "'" && (i === 0 || c[i-1] !== '\\')) { inStr = !inStr; continue; }
    if (inStr) continue;
    if (c.substring(i, i+4) === '<div' && (c[i+4] === '>' || c[i+4] === ' ')) opens++;
    if (c.substring(i, i+5) === '</div') closes++;
}
console.log('HTML div opens:', opens, 'closes:', closes, 'balanced:', opens === closes);
