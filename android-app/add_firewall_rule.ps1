# Adds inbound firewall rule for Apache HTTP (port 80) so phones on the same
# WiFi can reach XAMPP. Run as Administrator:
#   Start-Process powershell -Verb RunAs -ArgumentList '-ExecutionPolicy','Bypass','-File',"$PSScriptRoot\add_firewall_rule.ps1"
$out = netsh advfirewall firewall add rule name="Apache HTTP" dir=in action=allow protocol=TCP localport=80 2>&1
$out | Out-File -FilePath (Join-Path $PSScriptRoot 'fw_rule_result.txt') -Encoding UTF8

