# ============================================================
# NewHamster WebView APK build script (no Gradle needed)
# Usage:
#   .\build_apk.ps1
#   .\build_apk.ps1 -BaseUrl "http://192.168.1.3/newhamster/public/"
# ============================================================
param(
    [string]$BaseUrl = "http://192.168.1.3/newhamster/public/",
    [int]$VersionCode = 1,
    [string]$VersionName = "1.0.0"
)
$ErrorActionPreference = 'Stop'

$root     = $PSScriptRoot
if (-not $root) { $root = (Get-Location).Path }
$buildDir = Join-Path $root 'build'
$jbr      = 'C:\Program Files\Android\Android Studio\jbr'
$sdk      = "$env:LOCALAPPDATA\Android\Sdk"
$bt       = Join-Path $sdk 'build-tools\36.1.0'
$platform = Join-Path $sdk 'platforms\android-36.1\android.jar'

$env:JAVA_HOME = $jbr
$env:PATH = "$jbr\bin;$env:PATH"

Write-Host '== NewHamster APK build =='
Write-Host ("Base URL   : " + $BaseUrl)
Write-Host ("Version    : " + $VersionName + " (" + $VersionCode + ")")

if (-not (Test-Path $platform)) { throw "android.jar not found: $platform" }

# 0) clean + icons
if (Test-Path $buildDir) { Remove-Item $buildDir -Recurse -Force }
New-Item -ItemType Directory -Force -Path "$buildDir\gen", "$buildDir\classes", "$buildDir\dex" | Out-Null
if (-not (Test-Path (Join-Path $root 'res\mipmap-xxxhdpi\ic_launcher.png'))) {
    & (Join-Path $root 'gen_icons.ps1')
    if ($LASTEXITCODE -ne 0) { throw 'icon generation failed' }
}

# 1) inject BASE_URL into MainActivity.java
$mainJava = Join-Path $root 'java\com\newhamster\app\MainActivity.java'
$src = Get-Content $mainJava -Raw
$src = $src -replace 'public static final String BASE_URL = "[^"]*";',
    ('public static final String BASE_URL = "' + $BaseUrl + '";')
[System.IO.File]::WriteAllText($mainJava, $src)

# 2) aapt2: compile + link
& "$bt\aapt2.exe" compile --dir (Join-Path $root 'res') -o "$buildDir\res.zip"
if ($LASTEXITCODE -ne 0) { throw 'aapt2 compile failed' }
& "$bt\aapt2.exe" link -o "$buildDir\base.apk" -I $platform `
    --manifest (Join-Path $root 'AndroidManifest.xml') `
    --java "$buildDir\gen" `
    --min-sdk-version 23 --target-sdk-version 34 `
    --version-code $VersionCode --version-name $VersionName `
    "$buildDir\res.zip"
if ($LASTEXITCODE -ne 0) { throw 'aapt2 link failed' }

# 3) javac
$rjava = Get-ChildItem "$buildDir\gen" -Recurse -Filter 'R.java' |
    Select-Object -First 1 -ExpandProperty FullName
& "$jbr\bin\javac.exe" --release 8 -encoding UTF-8 -classpath $platform `
    -d "$buildDir\classes" $rjava $mainJava
if ($LASTEXITCODE -ne 0) { throw 'javac failed' }

# 4) d8 (dex)
$classFiles = Get-ChildItem "$buildDir\classes" -Recurse -Filter '*.class' |
    ForEach-Object { $_.FullName }
& "$bt\d8.bat" --release --lib $platform --min-api 23 --output "$buildDir\dex" $classFiles
if ($LASTEXITCODE -ne 0) { throw 'd8 failed' }
if (-not (Test-Path "$buildDir\dex\classes.dex")) { throw 'classes.dex missing' }

# 5) pack: copy base.apk entries as-is (STORED stays STORED + 4-byte aligned,
#    resources.arsc uncompressed rahega) + classes.dex add karo
. (Join-Path $root 'zip_lib.ps1')
New-PackedApk -BaseApk "$buildDir\base.apk" -DexFile "$buildDir\dex\classes.dex" `
    -OutApk "$buildDir\aligned.apk"

# 6) zipalign check
& "$bt\zipalign.exe" -c 4 "$buildDir\aligned.apk"
if ($LASTEXITCODE -ne 0) { throw 'zipalign check failed' }

# 7) keystore (first run par khud ban jata hai)
$ksDir = Join-Path $root 'ks'
New-Item -ItemType Directory -Force -Path $ksDir | Out-Null
$keystore = Join-Path $ksDir 'newhamster.keystore'
if (-not (Test-Path $keystore)) {
    Write-Host 'Generating signing keystore...'
    & "$jbr\bin\keytool.exe" -genkeypair -keystore $keystore -alias newhamster `
        -keyalg RSA -keysize 2048 -validity 10000 `
        -storepass newhamster123 -keypass newhamster123 `
        -dname "CN=NewHamster, OU=Apps, O=NewHamster, C=PK"
    if ($LASTEXITCODE -ne 0) { throw 'keytool failed' }
}

# 8) sign + verify
$outApk = "$buildDir\NewHamster.apk"
& "$bt\apksigner.bat" sign --ks $keystore --ks-pass pass:newhamster123 `
    --ks-key-alias newhamster --key-pass pass:newhamster123 `
    --out $outApk "$buildDir\aligned.apk"
if ($LASTEXITCODE -ne 0) { throw 'apksigner failed' }
& "$bt\apksigner.bat" verify $outApk
if ($LASTEXITCODE -ne 0) { throw 'apksigner verify failed' }

# 9) copy to website: public/app/newhamster.apk
$pubApp = Join-Path $root '..\public\app'
New-Item -ItemType Directory -Force -Path $pubApp | Out-Null
Copy-Item $outApk (Join-Path $pubApp 'newhamster.apk') -Force

$size = [math]::Round((Get-Item $outApk).Length / 1MB, 2)
Write-Host ''
Write-Host ("DONE -> " + $outApk + "  (" + $size + " MB)")
Write-Host ("Copied to website -> " + (Resolve-Path $pubApp).Path + "\newhamster.apk")
