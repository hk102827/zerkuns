# NewHamster Android App (WebView APK)

Ye folder aapki Laravel website ka **Android app (APK)** banata hai — bina Android
Studio project ke, sirf SDK build-tools + Android Studio ke bundled JDK se.

## Structure
- `AndroidManifest.xml` — app ka manifest (package: `com.newhamster.app`)
- `java/com/newhamster/app/MainActivity.java` — WebView app ka poora code
- `res/` — icons, splash screen, layout, colors
- `build_apk.ps1` — APK build script
- `gen_icons.ps1` — app icon generator
- `build/NewHamster.apk` — final signed APK
- `ks/newhamster.keystore` — signing key (ISE KABHI DELETE NA KAREIN!)
  - Alias: `newhamster`, Password: `newhamster123`
  - Update release ke liye yehi key chahiye hogi, warna users ko purani app
    uninstall kar ke nayi install karni paregi.

## URL kaise change karein (sab se zaroori)
App andar se website isi URL par kholta hai:
```
.\build_apk.ps1 -BaseUrl "http://192.168.1.3/newhamster/public/"
```
- **WiFi testing (abhi):** PC ka LAN IP (e.g. `http://192.168.1.3/newhamster/public/`)
- **Public hosting (baad me):** apna domain, e.g. `https://yourdomain.com/`
  (_https_ ho to behtar hai; `http` chalane ke liye app me cleartext allowed hai)

URL change karne ke baad dobara `.\build_apk.ps1` chalayein aur nayi APK ko
website ke `public/app/newhamster.apk` par copy karein (script khud copy karta hai).

## Build kaise chalein
```powershell
cd C:\xampp\htdocs\newhamster\android-app
powershell -ExecutionPolicy Bypass -File .\build_apk.ps1
```

## Website par download page
- Landing page: `http://<your-host>/newhamster/public/download.html`
  (short route: `/newhamster/public/download`)
- APK file: `public/app/newhamster.apk`
- Icon: `public/app/newhamster_icon.png`

## Phone par test (WiFi)
1. Phone aur PC **same WiFi** par hon.
2. Phone browser me kholein: `http://192.168.1.3/newhamster/public/download`
3. Agar page nahi khulta to PC par **admin PowerShell** me firewall allow karein:
   ```
   netsh advfirewall firewall add rule name="Apache HTTP" dir=in action=allow protocol=TCP localport=80
   ```
4. Download → Install → "Install unknown apps" allow karein.

## Version update
`build_apk.ps1 -VersionCode 2 -VersionName "1.0.1"` — har update par versionCode
barhayein (purane users ko update install karne ke liye).

## Notes
- IP DHCP se change ho sakta hai; router me PC ka IP **static** set kar dein ya
  jab IP badle to dobara build karein.
- APK chhoti hai (~40 KB) kyunki app sirf ek WebView wrapper hai — asli content
  website se aata hai, is liye **app chalne ke liye site accessible hona zaroori hai**.
