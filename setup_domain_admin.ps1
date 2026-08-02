# 1. Stop and disable DoliWamp services
Write-Host "Stopping DoliWamp services..." -ForegroundColor Yellow
$services = @("doliwampapache", "doliwampmysqld")
foreach ($svc in $services) {
    if (Get-Service -Name $svc -ErrorAction SilentlyContinue) {
        Stop-Service -Name $svc -Force -ErrorAction SilentlyContinue
        Set-Service -Name $svc -StartupType Manual -ErrorAction SilentlyContinue
        Write-Host "Service $svc stopped and set to Manual." -ForegroundColor Green
    }
}

# 2. Add entry to Windows hosts file
Write-Host "Configuring hosts file..." -ForegroundColor Yellow
$hostsPath = "C:\Windows\System32\drivers\etc\hosts"
$domain1 = "127.0.0.1 www.secure-study.com"
$domain2 = "127.0.0.1 secure-study.com"

$hostsContent = Get-Content $hostsPath
$changed = $false

if ($hostsContent -notcontains $domain1 -and -not ($hostsContent | Where-Object { $_ -match "127.0.0.1\s+www.secure-study.com" })) {
    Add-Content $hostsPath "`n$domain1"
    Write-Host "Added $domain1 to hosts file." -ForegroundColor Green
    $changed = $true
}
if ($hostsContent -notcontains $domain2 -and -not ($hostsContent | Where-Object { $_ -match "127.0.0.1\s+secure-study.com" })) {
    Add-Content $hostsPath "`n$domain2"
    Write-Host "Added $domain2 to hosts file." -ForegroundColor Green
    $changed = $true
}
if (-not $changed) {
    Write-Host "Domain already configured in hosts file." -ForegroundColor Green
}

# 3. Stop any orphaned mysqld.exe processes that might still block port 3306
Write-Host "Cleaning up orphaned mysqld processes..." -ForegroundColor Yellow
Stop-Process -Name mysqld -Force -ErrorAction SilentlyContinue

Write-Host "`nConfiguration complete!" -ForegroundColor Cyan
Write-Host "Please start Apache and MySQL from your XAMPP Control Panel now." -ForegroundColor Cyan
Write-Host "Press Enter to close this window..." -ForegroundColor Cyan
Read-Host
