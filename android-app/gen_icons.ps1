# NewHamster app icons generator (System.Drawing, no external tools)
$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing

$root = $PSScriptRoot
if (-not $root) { $root = (Get-Location).Path }
$resDir = Join-Path $root 'res'

function New-AppIcon {
    param([int]$Size, [string]$Path)

    $bmp = New-Object System.Drawing.Bitmap($Size, $Size)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::AntiAliasGridFit
    $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality

    # rounded-rect background (gradient purple -> dark)
    $r = [int]($Size * 0.24)
    $d = $r * 2
    $shape = New-Object System.Drawing.Drawing2D.GraphicsPath
    $shape.AddArc(0, 0, $d, $d, 180, 90)
    $shape.AddArc($Size - $d, 0, $d, $d, 270, 90)
    $shape.AddArc($Size - $d, $Size - $d, $d, $d, 0, 90)
    $shape.AddArc(0, $Size - $d, $d, $d, 90, 90)
    $shape.CloseFigure()

    $rect = New-Object System.Drawing.Rectangle(0, 0, $Size, $Size)
    $grad = New-Object System.Drawing.Drawing2D.LinearGradientBrush($rect,
        [System.Drawing.Color]::FromArgb(255, 42, 27, 92),
        [System.Drawing.Color]::FromArgb(255, 15, 12, 41), 90.0)
    $g.FillPath($grad, $shape)

    $gold = [System.Drawing.Color]::FromArgb(255, 245, 183, 10)

    # hamster "ears" (two circles at top)
    $earFill = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 76, 61, 143))
    $earPen = New-Object System.Drawing.Pen($gold, [single]($Size * 0.025))
    $er = [int]($Size * 0.22)
    $g.FillEllipse($earFill, [int]($Size * 0.22), [int]($Size * 0.08), $er, $er)
    $g.DrawEllipse($earPen, [int]($Size * 0.22), [int]($Size * 0.08), $er, $er)
    $g.FillEllipse($earFill, [int]($Size * 0.56), [int]($Size * 0.08), $er, $er)
    $g.DrawEllipse($earPen, [int]($Size * 0.56), [int]($Size * 0.08), $er, $er)

    # NH text
    $goldBrush = New-Object System.Drawing.SolidBrush($gold)
    $font = New-Object System.Drawing.Font('Segoe UI', [single]($Size * 0.34),
        [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $textRect = New-Object System.Drawing.RectangleF(0, [single]($Size * 0.10), [single]$Size, [single]($Size * 0.82))
    $g.DrawString('NH', $font, $goldBrush, $textRect, $sf)

    $bmp.Save($Path, [System.Drawing.Imaging.ImageFormat]::Png)
    $g.Dispose(); $bmp.Dispose()
}

$densities = [ordered]@{
    'mipmap-mdpi'    = 48
    'mipmap-hdpi'    = 72
    'mipmap-xhdpi'   = 96
    'mipmap-xxhdpi'  = 144
    'mipmap-xxxhdpi' = 192
}
foreach ($k in $densities.Keys) {
    $dir = Join-Path $resDir $k
    New-Item -ItemType Directory -Force -Path $dir | Out-Null
    New-AppIcon -Size $densities[$k] -Path (Join-Path $dir 'ic_launcher.png')
}

New-Item -ItemType Directory -Force -Path (Join-Path $resDir 'drawable-nodpi') | Out-Null
New-AppIcon -Size 192 -Path (Join-Path $resDir 'drawable-nodpi\splash_logo.png')

# 512px icon for the website download page
$pubApp = Join-Path $root '..\public\app'
New-Item -ItemType Directory -Force -Path $pubApp | Out-Null
New-AppIcon -Size 512 -Path (Join-Path $pubApp 'newhamster_icon.png')

Write-Host 'Icons generated OK.'
