# Minimal ZIP writer for APK packing.
# - Copies entries from base.apk preserving the ORIGINAL compression method
# - Keeps STORED entries (resources.arsc) uncompressed + 4-byte aligned
# - Adds classes.dex as DEFLATED
function Get-Crc32Table {
    $table = New-Object 'uint32[]' 256
    for ($i = 0; $i -lt 256; $i++) {
        $c = [uint32]$i
        for ($j = 0; $j -lt 8; $j++) {
            if ($c -band 1) { $c = ([uint32]3988392397) -bxor ($c -shr 1) } else { $c = $c -shr 1 }
        }
        $table[$i] = $c
    }
    return $table
}

function Get-Crc32 {
    param([byte[]]$Data, [uint32[]]$Table)
    $crc = [uint32]4294967295
    foreach ($b in $Data) {
        $idx = [int](($crc -bxor [uint32]$b) -band 0xFF)
        $crc = ([uint32]$Table[$idx]) -bxor ([uint32]($crc -shr 8))
    }
    return ([uint32]($crc -bxor [uint32]4294967295))
}

function New-PackedApk {
    param([string]$BaseApk, [string]$DexFile, [string]$OutApk)

    $table = Get-Crc32Table
    $base = [System.IO.File]::ReadAllBytes($BaseApk)

    # locate End Of Central Directory
    $pos = -1
    $start = [Math]::Max(0, $base.Length - 66000)
    for ($i = $base.Length - 22; $i -ge $start; $i--) {
        if ([BitConverter]::ToUInt32($base, $i) -eq 0x06054b50) { $pos = $i; break }
    }
    if ($pos -lt 0) { throw 'EOCD not found in base apk' }
    $entryCount = [BitConverter]::ToUInt16($base, $pos + 10)
    $cdOffset  = [BitConverter]::ToUInt32($base, $pos + 16)

    # read central directory (method, sizes, data)
    $entries = New-Object System.Collections.Generic.List[object]
    $p = [int]$cdOffset
    for ($n = 0; $n -lt $entryCount; $n++) {
        if ([BitConverter]::ToUInt32($base, $p) -ne 0x02014b50) { throw "bad central directory at $p" }
        $method = [BitConverter]::ToUInt16($base, $p + 10)
        $crc    = [BitConverter]::ToUInt32($base, $p + 16)
        $csize  = [BitConverter]::ToUInt32($base, $p + 20)
        $usize  = [BitConverter]::ToUInt32($base, $p + 24)
        $fnLen  = [BitConverter]::ToUInt16($base, $p + 28)
        $exLen  = [BitConverter]::ToUInt16($base, $p + 30)
        $cmLen  = [BitConverter]::ToUInt16($base, $p + 32)
        $lho    = [int][BitConverter]::ToUInt32($base, $p + 42)
        $name   = [System.Text.Encoding]::UTF8.GetString($base, $p + 46, $fnLen)
        $lFnLen = [BitConverter]::ToUInt16($base, $lho + 26)
        $lExLen = [BitConverter]::ToUInt16($base, $lho + 28)
        $dataStart = $lho + 30 + $lFnLen + $lExLen
        $data = New-Object byte[] $csize
        [Array]::Copy($base, $dataStart, $data, 0, $csize)
        $entries.Add([pscustomobject]@{ Name=$name; Method=$method; Crc=$crc; Csize=$csize; Usize=$usize; Data=$data })
        $p += 46 + $fnLen + $exLen + $cmLen
    }

    # classes.dex -> deflate
    $dex = [System.IO.File]::ReadAllBytes($DexFile)
    $dexCrc = Get-Crc32 -Data $dex -Table $table
    $ms = New-Object System.IO.MemoryStream
    $def = New-Object System.IO.Compression.DeflateStream($ms,
        [System.IO.Compression.CompressionLevel]::Optimal, $true)
    $def.Write($dex, 0, $dex.Length)
    $def.Dispose()
    $dexComp = $ms.ToArray(); $ms.Dispose()
    $entries.Add([pscustomobject]@{ Name='classes.dex'; Method=8; Crc=$dexCrc; Csize=$dexComp.Length; Usize=$dex.Length; Data=$dexComp })

    # write new zip
    $fs = [System.IO.File]::Create($OutApk)
    $bw = New-Object System.IO.BinaryWriter($fs)
    $now = [DateTime]::Now
    $dosTime = [uint16]((($now.Hour -shl 11) -bor ($now.Minute -shl 5) -bor ([int]($now.Second / 2))) -band 0xFFFF)
    $dosDate = [uint16](((($now.Year - 1980) -shl 9) -bor ($now.Month -shl 5) -bor $now.Day) -band 0xFFFF)
    $cdRecords = New-Object System.Collections.Generic.List[object]

    foreach ($e in $entries) {
        $nameB = [System.Text.Encoding]::UTF8.GetBytes($e.Name)
        $extraLen = [uint16]0
        $extraB = New-Object byte[] 0
        if ($e.Method -eq 0) {
            $dataPos = $bw.BaseStream.Position + 30 + $nameB.Length
            $pad = (4 - ($dataPos % 4)) % 4
            if ($pad -gt 0) {
                $pad += 4   # TLV extra field: 4-byte header + payload
                $extraLen = [uint16]$pad
                $extraB = New-Object byte[] $pad
                $extraB[0] = 0x35; $extraB[1] = 0xD9
                $extraB[2] = [byte]($pad - 4); $extraB[3] = 0
            }
        }
        $localOffset = [uint32]$bw.BaseStream.Position
        $bw.Write([uint32]0x04034b50)
        $bw.Write([uint16]20); $bw.Write([uint16]0)
        $bw.Write([uint16]$e.Method)
        $bw.Write($dosTime); $bw.Write($dosDate)
        $bw.Write([uint32]$e.Crc); $bw.Write([uint32]$e.Csize); $bw.Write([uint32]$e.Usize)
        $bw.Write([uint16]$nameB.Length); $bw.Write($extraLen)
        $bw.Write($nameB)
        if ($extraLen -gt 0) { $bw.Write($extraB) }
        $bw.Write($e.Data)
        $cdRecords.Add([pscustomobject]@{ Name=$e.Name; Method=$e.Method; Crc=$e.Crc; Csize=$e.Csize; Usize=$e.Usize; ExtraLen=$extraLen; Offset=$localOffset })
    }

    $cdOffset2 = [uint32]$bw.BaseStream.Position
    foreach ($r in $cdRecords) {
        $nameB = [System.Text.Encoding]::UTF8.GetBytes($r.Name)
        $bw.Write([uint32]0x02014b50)
        $bw.Write([uint16]20); $bw.Write([uint16]20); $bw.Write([uint16]0)
        $bw.Write([uint16]$r.Method)
        $bw.Write($dosTime); $bw.Write($dosDate)
        $bw.Write([uint32]$r.Crc); $bw.Write([uint32]$r.Csize); $bw.Write([uint32]$r.Usize)
        $bw.Write([uint16]$nameB.Length); $bw.Write([uint16]$r.ExtraLen); $bw.Write([uint16]0)
        $bw.Write([uint16]0); $bw.Write([uint16]0); $bw.Write([uint32]0)
        $bw.Write([uint32]$r.Offset)
        $bw.Write($nameB)
        if ($r.ExtraLen -gt 0) { $bw.Write((New-Object byte[] $r.ExtraLen)) }
    }
    $cdSize = [uint32]($bw.BaseStream.Position - $cdOffset2)
    $bw.Write([uint32]0x06054b50)
    $bw.Write([uint16]0); $bw.Write([uint16]0)
    $bw.Write([uint16]$cdRecords.Count); $bw.Write([uint16]$cdRecords.Count)
    $bw.Write($cdSize); $bw.Write($cdOffset2)
    $bw.Write([uint16]0)
    $bw.Flush(); $bw.Dispose(); $fs.Dispose()
}

