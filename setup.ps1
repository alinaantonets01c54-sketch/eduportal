<#
  EduPortal: автоматичне встановлення залежностей і запуск (Windows, PowerShell 5.1+).
  Зазвичай викликається з start.bat. Повторний запуск пропускає вже виконані кроки.

  Параметри:
    -Port 8000            порт сайту
    -Sqlite               працювати з SQLite замість MariaDB
    -MySql                знову спробувати MariaDB, якщо раніше було вибрано SQLite
    -RootPassword "..."   пароль root, якщо MariaDB/MySQL уже стоїть і має пароль
    -Fresh                перестворити базу з демонстраційними даними
    -NoServe              лише встановити, сервер не запускати
#>
param(
    [int]$Port = 8000,
    [switch]$Sqlite,
    [switch]$MySql,
    [string]$RootPassword = '',
    [switch]$Fresh,
    [switch]$NoServe,
    [switch]$DbOnly
)

$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'
try { [Console]::OutputEncoding = [Text.Encoding]::UTF8 } catch { }
[Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor [Net.SecurityProtocolType]::Tls12

$Root = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location -LiteralPath $Root
$State = Join-Path $Root '.setup'
New-Item -ItemType Directory -Force -Path $State | Out-Null
$EnvFile = Join-Path $Root '.env'
$Utf8NoBom = New-Object System.Text.UTF8Encoding $false
$script:ExtraPath = @()

$DbName = 'eduportal'
$DbUser = 'eduportal_user'
$DbPass = 'LocalPass2026'

# ---------- вивід ----------
function Step([string]$m) { Write-Host ''; Write-Host "==> $m" -ForegroundColor Cyan }
function Ok([string]$m) { Write-Host "    $m" -ForegroundColor Green }
function Info([string]$m) { Write-Host "    $m" -ForegroundColor Gray }
function Warn([string]$m) { Write-Host "    $m" -ForegroundColor Yellow }
function Fail([string]$m) {
    Write-Host ''
    Write-Host "[ПОМИЛКА] $m" -ForegroundColor Red
    exit 1
}

# ---------- допоміжні функції ----------
function Test-Admin {
    $id = [Security.Principal.WindowsIdentity]::GetCurrent()
    return (New-Object Security.Principal.WindowsPrincipal $id).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
}

function Update-SessionPath {
    $machine = [Environment]::GetEnvironmentVariable('Path', 'Machine')
    $user = [Environment]::GetEnvironmentVariable('Path', 'User')
    $links = Join-Path $env:LOCALAPPDATA 'Microsoft\WinGet\Links'
    $parts = @($script:ExtraPath) + @($machine, $user, $links) | Where-Object { $_ }
    $env:Path = $parts -join ';'
}

function Add-SessionPath([string]$dir) {
    if ($dir -and (Test-Path -LiteralPath $dir) -and ($script:ExtraPath -notcontains $dir)) {
        $script:ExtraPath = @($dir) + $script:ExtraPath
    }
    Update-SessionPath
}

# Запускає програму й зупиняє скрипт, якщо вона завершилась з помилкою.
function Invoke-Checked {
    param([string]$Exe, [string[]]$Arguments)
    & $Exe @Arguments
    if ($LASTEXITCODE -ne 0) {
        Fail ("Команда завершилась з кодом {0}: {1} {2}" -f $LASTEXITCODE, $Exe, ($Arguments -join ' '))
    }
}

# Тихий запуск: повертає вивід або $null, якщо команда впала.
function Invoke-Quiet {
    param([string]$Exe, [string[]]$Arguments)
    $old = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    try {
        $out = & $Exe @Arguments 2>$null
        if ($LASTEXITCODE -ne 0) { return $null }
        if ($null -eq $out) { return '' }
        return (@($out) -join "`n")
    } catch {
        return $null
    } finally {
        $ErrorActionPreference = $old
    }
}

function Install-WithWinget {
    param([string]$Id, [string]$Custom = '')
    if (-not (Get-Command winget -ErrorAction SilentlyContinue)) {
        Fail "Не знайдено winget. Встановіть «App Installer» з Microsoft Store (або оновіть Windows) і запустіть start.bat ще раз."
    }
    Info "winget install $Id (це може зайняти кілька хвилин)"
    $wingetArgs = @('install', '--id', $Id, '-e', '--silent', '--accept-source-agreements', '--accept-package-agreements')
    if ($Custom) { $wingetArgs += @('--custom', $Custom) }
    $old = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    & winget @wingetArgs
    $ErrorActionPreference = $old
    # Код повернення не перевіряємо: winget повертає помилку й тоді, коли пакет уже стоїть.
    Update-SessionPath
}

function Test-Port([int]$p) {
    $client = New-Object System.Net.Sockets.TcpClient
    try {
        $ar = $client.BeginConnect('127.0.0.1', $p, $null, $null)
        if (-not $ar.AsyncWaitHandle.WaitOne(1000)) { return $false }
        $client.EndConnect($ar)
        return $true
    } catch {
        return $false
    } finally {
        $client.Close()
    }
}

function Get-FileSha([string]$path) {
    if (-not (Test-Path -LiteralPath $path)) { return '' }
    return (Get-FileHash -LiteralPath $path -Algorithm SHA256).Hash
}

function Read-Marker([string]$name) {
    $f = Join-Path $State $name
    if (Test-Path -LiteralPath $f) { return ([IO.File]::ReadAllText($f)).Trim() }
    return ''
}

function Write-Marker([string]$name, [string]$value) {
    [IO.File]::WriteAllText((Join-Path $State $name), $value, $Utf8NoBom)
}

# ---------- .env ----------
function Get-EnvValue([string]$key) {
    if (-not (Test-Path -LiteralPath $EnvFile)) { return '' }
    foreach ($line in [IO.File]::ReadAllLines($EnvFile)) {
        if ($line -match ('^\s*' + [regex]::Escape($key) + '=(.*)$')) {
            return $Matches[1].Trim().Trim('"')
        }
    }
    return ''
}

function Set-EnvValue([string]$key, [string]$value) {
    $out = New-Object System.Collections.Generic.List[string]
    $found = $false
    foreach ($line in [IO.File]::ReadAllLines($EnvFile)) {
        if ($line -match ('^\s*#?\s*' + [regex]::Escape($key) + '=')) {
            if (-not $found) { $out.Add("$key=$value"); $found = $true }
        } else {
            $out.Add($line)
        }
    }
    if (-not $found) { $out.Add("$key=$value") }
    [IO.File]::WriteAllLines($EnvFile, $out.ToArray(), $Utf8NoBom)
}

function Disable-EnvKey([string]$key) {
    $out = New-Object System.Collections.Generic.List[string]
    foreach ($line in [IO.File]::ReadAllLines($EnvFile)) {
        if ($line -match ('^\s*' + [regex]::Escape($key) + '=')) { $out.Add("# $line") } else { $out.Add($line) }
    }
    [IO.File]::WriteAllLines($EnvFile, $out.ToArray(), $Utf8NoBom)
}

# ---------- MariaDB (сервер і служба) ----------
function Get-DbService {
    return Get-Service -ErrorAction SilentlyContinue | Where-Object { $_.Name -match '^(MariaDB|MySQL)' } | Select-Object -First 1
}

function Get-MariaDbBin {
    $hit = Get-ChildItem -Path "$env:ProgramFiles\MariaDB*\bin\mysql_install_db.exe" -ErrorAction SilentlyContinue |
        Sort-Object FullName -Descending | Select-Object -First 1
    if ($hit) { return $hit.DirectoryName }
    return $null
}

# Потребує прав адміністратора. Повертає $true, якщо сервер слухає порт 3306.
function Install-MariaDbServer {
    if (Test-Port 3306) { return $true }
    $svc = Get-DbService
    if (-not $svc) {
        if (-not (Get-MariaDbBin)) {
            Install-WithWinget -Id 'MariaDB.Server' -Custom 'SERVICENAME=MariaDB PORT=3306'
        }
        $svc = Get-DbService
        if (-not $svc) {
            $bin = Get-MariaDbBin
            if (-not $bin) { Warn 'MariaDB не встановилась.'; return $false }
            $data = Join-Path $env:ProgramData 'MariaDB\data'
            if (-not (Test-Path -LiteralPath $data)) {
                Info 'Створюю каталог даних і службу MariaDB'
                & (Join-Path $bin 'mysql_install_db.exe') "--datadir=$data" '--service=MariaDB' '--port=3306'
            }
            $svc = Get-DbService
        }
    }
    if (-not $svc) { Warn 'Служба MariaDB не знайдена.'; return $false }
    if ($svc.Status -ne 'Running') {
        Info "Запускаю службу $($svc.Name)"
        Set-Service -Name $svc.Name -StartupType Automatic
        Start-Service -Name $svc.Name
    }
    for ($i = 0; $i -lt 20; $i++) {
        if (Test-Port 3306) { return $true }
        Start-Sleep -Seconds 1
    }
    return (Test-Port 3306)
}

Update-SessionPath

if ($DbOnly) {
    # Окремий процес з правами адміністратора: лише сервер БД.
    Start-Transcript -Path (Join-Path $State 'mariadb-install.log') -Force | Out-Null
    $ok = $false
    try { $ok = Install-MariaDbServer } catch { Write-Host $_ -ForegroundColor Red }
    Stop-Transcript | Out-Null
    if ($ok) { exit 0 } else { exit 1 }
}

Write-Host 'EduPortal: підготовка до запуску' -ForegroundColor White

# ---------- 1. PHP ----------
Step 'PHP 8.2+'

function Find-Php {
    $candidates = @()
    $cmd = Get-Command php -ErrorAction SilentlyContinue
    if ($cmd) { $candidates += $cmd.Source }
    $candidates += Get-ChildItem -Path @(
        "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\PHP.PHP*\php.exe",
        "$env:ProgramFiles\PHP*\php.exe",
        'C:\php*\php.exe',
        'C:\tools\php*\php.exe',
        'C:\xampp\php\php.exe'
    ) -ErrorAction SilentlyContinue | Sort-Object FullName -Descending | ForEach-Object { $_.FullName }
    foreach ($p in $candidates) {
        $v = Invoke-Quiet $p @('-n', '-r', 'echo PHP_VERSION_ID;')
        if ($v -and ($v -match '(\d{5})\s*$') -and ([int]$Matches[1] -ge 80200)) { return $p }
    }
    return $null
}

function Resolve-RealPath([string]$path) {
    $item = Get-Item -LiteralPath $path -Force
    if ($item.LinkType -and $item.Target) {
        $target = @($item.Target)[0]
        if (-not [IO.Path]::IsPathRooted($target)) { $target = Join-Path $item.DirectoryName $target }
        return $target
    }
    return $item.FullName
}

$phpPath = Find-Php
if (-not $phpPath) {
    Install-WithWinget -Id 'PHP.PHP.8.3'
    $phpPath = Find-Php
}
if (-not $phpPath) {
    # Найчастіша причина: немає Visual C++ Redistributable, без нього php.exe не стартує.
    Install-WithWinget -Id 'Microsoft.VCRedist.2015+.x64'
    $phpPath = Find-Php
}
if (-not $phpPath) { Fail 'Не вдалося встановити PHP. Встановіть PHP 8.3 вручну (https://windows.php.net/download) і запустіть start.bat ще раз.' }

$phpBinary = Invoke-Quiet $phpPath @('-n', '-r', 'echo PHP_BINARY;')
if (-not $phpBinary) { $phpBinary = $phpPath }
$PhpDir = Split-Path -Parent (Resolve-RealPath $phpBinary.Trim())
$Php = Join-Path $PhpDir 'php.exe'
Add-SessionPath $PhpDir
Ok ("PHP {0} ({1})" -f (Invoke-Quiet $Php @('-n', '-r', 'echo PHP_VERSION;')), $Php)

# Власний php.ini проєкту: системний PHP не змінюємо, вмикаємо потрібні розширення через PHPRC.
$baseIni = Invoke-Quiet $Php @('-r', 'echo php_ini_loaded_file();')
if (-not $baseIni -or -not (Test-Path -LiteralPath $baseIni)) {
    $baseIni = @('php.ini', 'php.ini-development', 'php.ini-production') | ForEach-Object { Join-Path $PhpDir $_ } |
        Where-Object { Test-Path -LiteralPath $_ } | Select-Object -First 1
}
$iniText = ''
if ($baseIni) { $iniText = [IO.File]::ReadAllText($baseIni) }
$extDir = Join-Path $PhpDir 'ext'
$iniText = [regex]::Replace($iniText, '(?m)^\s*extension_dir\s*=.*$', '')
$iniLines = New-Object System.Collections.Generic.List[string]
$iniLines.Add($iniText)
$iniLines.Add('')
$iniLines.Add('; ---- EduPortal setup.ps1 ----')
if (Test-Path -LiteralPath $extDir) { $iniLines.Add("extension_dir = `"$extDir`"") }
foreach ($ext in @('curl', 'fileinfo', 'gd', 'mbstring', 'openssl', 'pdo_mysql', 'pdo_sqlite', 'sqlite3', 'zip')) {
    $dll = Join-Path $extDir "php_$ext.dll"
    $already = $iniText -match ('(?m)^\s*extension\s*=\s*"?(php_)?' + $ext + '(\.dll)?"?\s*$')
    if ((Test-Path -LiteralPath $dll) -and -not $already) { $iniLines.Add("extension=$ext") }
}
$iniLines.Add('memory_limit = 512M')
$projectIni = Join-Path $State 'php.ini'
[IO.File]::WriteAllText($projectIni, ($iniLines -join "`r`n"), $Utf8NoBom)
$env:PHPRC = $projectIni

$modules = (Invoke-Quiet $Php @('-m')) -split "`n" | ForEach-Object { $_.Trim().ToLower() }
foreach ($m in @('mbstring', 'openssl', 'fileinfo', 'pdo_sqlite')) {
    if ($modules -notcontains $m) { Fail "У PHP немає розширення $m. Перевірте папку $extDir." }
}
$hasPdoMysql = $modules -contains 'pdo_mysql'
Ok 'Розширення PHP увімкнено (php.ini проєкту: .setup\php.ini)'

# ---------- 2. Composer ----------
Step 'Composer'
$ComposerPhar = Join-Path $State 'composer.phar'
if (-not (Test-Path -LiteralPath $ComposerPhar)) {
    Info 'Завантажую composer.phar з getcomposer.org'
    try {
        Invoke-WebRequest -Uri 'https://getcomposer.org/download/latest-stable/composer.phar' -OutFile $ComposerPhar -UseBasicParsing
    } catch {
        Remove-Item -LiteralPath $ComposerPhar -ErrorAction SilentlyContinue
        Fail "Не вдалося завантажити Composer: $($_.Exception.Message)"
    }
}
Ok ("Composer {0}" -f (Invoke-Quiet $Php @($ComposerPhar, '--version', '--no-ansi')))

# ---------- 3. Node.js ----------
Step 'Node.js 20.19+ / 22.12+'

function Test-NodeOk {
    Add-SessionPath (Join-Path $env:ProgramFiles 'nodejs')
    $v = Invoke-Quiet 'node' @('-v')
    if (-not $v -or $v -notmatch 'v(\d+)\.(\d+)') { return $false }
    $major = [int]$Matches[1]; $minor = [int]$Matches[2]
    return (($major -eq 20 -and $minor -ge 19) -or ($major -eq 22 -and $minor -ge 12) -or ($major -ge 23))
}

if (-not (Test-NodeOk)) {
    Install-WithWinget -Id 'OpenJS.NodeJS.LTS'
    if (-not (Test-NodeOk)) {
        Fail 'Потрібен Node.js 22 LTS або новіший. Встановіть його з https://nodejs.org і запустіть start.bat ще раз.'
    }
}
Ok ("Node {0}, npm {1}" -f (Invoke-Quiet 'node' @('-v')), (Invoke-Quiet 'npm.cmd' @('-v')))

# ---------- 4. База даних ----------
Step 'База даних'

if (-not (Test-Path -LiteralPath $EnvFile)) {
    Copy-Item -LiteralPath (Join-Path $Root '.env.example') -Destination $EnvFile
    Ok 'Створено .env з .env.example'
}
Set-EnvValue 'APP_URL' "http://127.0.0.1:$Port"

function Test-AppDb {
    $env:EP_HOST = '127.0.0.1'; $env:EP_PORT = '3306'
    $env:EP_USER = $DbUser; $env:EP_PASS = $DbPass; $env:EP_DB = $DbName
    return ($null -ne (Invoke-Quiet $Php @('scripts\db.php', 'ping')))
}

function Initialize-MariaDb {
    if (-not $hasPdoMysql) { Warn 'У PHP немає pdo_mysql.'; return $false }
    if (Test-AppDb) { return $true }

    if (-not (Test-Port 3306)) {
        Info 'MariaDB не запущена. Для встановлення й запуску служби потрібні права адміністратора.'
        $ok = $false
        try {
            # Окремий процес: якщо встановлення впаде, основний скрипт продовжить роботу на SQLite.
            $argLine = "-NoProfile -ExecutionPolicy Bypass -File `"$PSCommandPath`" -DbOnly"
            if (Test-Admin) {
                $proc = Start-Process -FilePath 'powershell.exe' -ArgumentList $argLine -Wait -PassThru -NoNewWindow
            } else {
                $proc = Start-Process -FilePath 'powershell.exe' -ArgumentList $argLine -Verb RunAs -Wait -PassThru
            }
            $ok = ($proc.ExitCode -eq 0)
        } catch {
            Warn 'Запит прав адміністратора відхилено.'
        }
        if (-not $ok) { Warn 'Не вдалося запустити MariaDB (журнал: .setup\mariadb-install.log).'; return $false }
    }

    # Сервер працює: створюємо базу й користувача від імені root.
    $env:EP_USER = 'root'; $env:EP_PASS = $RootPassword
    $env:EP_DB = $DbName; $env:EP_APP_USER = $DbUser; $env:EP_APP_PASS = $DbPass
    if ($null -eq (Invoke-Quiet $Php @('scripts\db.php', 'provision'))) {
        Warn 'Не вдалося увійти в MariaDB як root. Якщо в root є пароль, запустіть: start.bat -RootPassword "пароль"'
        return $false
    }
    return (Test-AppDb)
}

$currentDb = Get-EnvValue 'DB_CONNECTION'
$useSqlite = $Sqlite -or ($currentDb -eq 'sqlite' -and -not $MySql)
if (-not $useSqlite) {
    if (Initialize-MariaDb) {
        Set-EnvValue 'DB_CONNECTION' 'mysql'
        Set-EnvValue 'DB_HOST' '127.0.0.1'
        Set-EnvValue 'DB_PORT' '3306'
        Set-EnvValue 'DB_DATABASE' $DbName
        Set-EnvValue 'DB_USERNAME' $DbUser
        Set-EnvValue 'DB_PASSWORD' $DbPass
        Ok "MariaDB: база $DbName, користувач $DbUser"
    } else {
        Warn 'Переходжу на SQLite, щоб сайт усе одно запустився. Щоб пізніше спробувати MariaDB: start.bat -MySql'
        $useSqlite = $true
    }
}
if ($useSqlite) {
    $sqliteFile = Join-Path $Root 'database\database.sqlite'
    if (-not (Test-Path -LiteralPath $sqliteFile)) { New-Item -ItemType File -Path $sqliteFile | Out-Null }
    Set-EnvValue 'DB_CONNECTION' 'sqlite'
    foreach ($k in @('DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD')) { Disable-EnvKey $k }
    Ok 'SQLite: database\database.sqlite'
}

# ---------- 5. Пакети PHP ----------
Step 'composer install'
$lockSha = Get-FileSha (Join-Path $Root 'composer.lock')
if ((Test-Path -LiteralPath (Join-Path $Root 'vendor\autoload.php')) -and ((Read-Marker 'composer.sha') -eq $lockSha)) {
    Ok 'Без змін, пропускаю'
} else {
    Invoke-Checked $Php @($ComposerPhar, 'install', '--no-interaction', '--prefer-dist', '--no-progress')
    Write-Marker 'composer.sha' $lockSha
    Ok 'Готово'
}

if (-not (Get-EnvValue 'APP_KEY')) {
    Invoke-Checked $Php @('artisan', 'key:generate', '--force')
}

# ---------- 6. Пакети Node і збірка ----------
Step 'npm install і npm run build'
$npmSha = Get-FileSha (Join-Path $Root 'package-lock.json')
$npmChanged = $false
if ((Test-Path -LiteralPath (Join-Path $Root 'node_modules')) -and ((Read-Marker 'npm.sha') -eq $npmSha)) {
    Ok 'node_modules без змін, пропускаю'
} else {
    if ($npmSha) { Invoke-Checked 'npm.cmd' @('ci', '--no-audit', '--no-fund') } else { Invoke-Checked 'npm.cmd' @('install', '--no-audit', '--no-fund') }
    Write-Marker 'npm.sha' $npmSha
    $npmChanged = $true
}

$manifest = Join-Path $Root 'public\build\manifest.json'
$needBuild = $npmChanged -or -not (Test-Path -LiteralPath $manifest)
if (-not $needBuild) {
    $builtAt = (Get-Item -LiteralPath $manifest).LastWriteTimeUtc
    $newest = Get-ChildItem -LiteralPath (Join-Path $Root 'resources') -Recurse -File |
        Sort-Object LastWriteTimeUtc -Descending | Select-Object -First 1
    if ($newest -and $newest.LastWriteTimeUtc -gt $builtAt) { $needBuild = $true }
}
if ($needBuild) {
    Invoke-Checked 'npm.cmd' @('run', 'build')
    Ok 'Фронтенд зібрано'
} else {
    Ok 'Збірка актуальна, пропускаю'
}

# ---------- 7. Міграції й демонстраційні дані ----------
Step 'Міграції і демонстраційні дані'
Invoke-Checked $Php @('artisan', 'config:clear')
if ($Fresh) {
    Invoke-Checked $Php @('artisan', 'migrate:fresh', '--seed', '--force')
} else {
    Invoke-Checked $Php @('artisan', 'migrate', '--force')
    $users = Invoke-Quiet $Php @('scripts\db.php', 'users')
    if ($users -match '^\s*0\s*$') {
        Invoke-Checked $Php @('artisan', 'db:seed', '--force')
        Ok 'Демонстраційні дані завантажено'
    } else {
        Ok 'Дані вже є, сідер пропускаю (перестворити: start.bat -Fresh)'
    }
}
if (-not (Test-Path -LiteralPath (Join-Path $Root 'public\storage'))) {
    Invoke-Checked $Php @('artisan', 'storage:link')
}

# ---------- 8. Запуск ----------
$url = "http://127.0.0.1:$Port"
Write-Host ''
Write-Host 'Готово.' -ForegroundColor Green
Write-Host "  Сайт:           $url"
Write-Host '  Адміністратор:  admin@eduportal.test / DemoPass123!'
Write-Host '  Слухачка:       alisa@eduportal.test / DemoPass123!'
if ($NoServe) { exit 0 }

Write-Host '  Зупинити сервер: Ctrl+C'
Start-Process -FilePath 'powershell.exe' -WindowStyle Hidden -ArgumentList "-NoProfile -Command Start-Sleep -Seconds 3; Start-Process '$url'"
& $Php artisan serve --host=127.0.0.1 "--port=$Port"
