<#
    Cabana theme deploy -> SiteGround (cabanarealestates.com)

    Usage:
        .\deploy.ps1 -DryRun     # show what would upload, touch nothing
        .\deploy.ps1             # back up, upload, purge cache
        .\deploy.ps1 -NoBackup   # skip the server-side backup (not advised)

    Requires the 'cabana' host alias in ~/.ssh/config.

    NOTE: this overwrites/adds files. It does NOT delete files removed locally.
    If you delete a theme file, remove it on the server by hand.
#>
param(
    [switch]$DryRun,
    [switch]$NoBackup
)

$ErrorActionPreference = 'Stop'

$RemoteAlias  = 'cabana'
$ThemeDir     = '~/www/cabanarealestates.com/public_html/wp-content/themes/Cabana'
$WpRoot       = '~/www/cabanarealestates.com/public_html'
$BackupRoot   = '~/theme-backups'          # outside public_html, so not web-readable
$Stamp        = Get-Date -Format 'yyyyMMdd-HHmmss'
$LocalRoot    = $PSScriptRoot
$Tarball      = Join-Path $env:TEMP "cabana-deploy-$Stamp.tar.gz"
$RemoteTar    = "/tmp/cabana-deploy-$Stamp.tar.gz"

# Dev-only cruft that must never reach a public web server.
$Excludes = @(
    '.git', '.idea', '.gitignore',
    '*.md', 'README_FIRST.txt',
    'deploy.ps1', '*.tar.gz', '*.zip'
)

function Invoke-Remote([string]$Cmd) {
    $out = ssh -o BatchMode=yes $RemoteAlias $Cmd 2>&1
    if ($LASTEXITCODE -ne 0) { throw "Remote command failed:`n$out" }
    return $out
}

Write-Host "`n=== Cabana deploy ===" -ForegroundColor Cyan
Write-Host "Local : $LocalRoot"
Write-Host "Remote: $RemoteAlias`:$ThemeDir`n"

# --- Build the tarball -------------------------------------------------------
$tarArgs = @('-czf', $Tarball)
foreach ($e in $Excludes) { $tarArgs += "--exclude=$e" }
$tarArgs += @('-C', $LocalRoot, '.')

tar @tarArgs
if ($LASTEXITCODE -ne 0) { throw 'tar failed' }

$manifest = (tar -tzf $Tarball) | Where-Object { $_ -notmatch '/$' }
Write-Host "Files to deploy ($($manifest.Count)):" -ForegroundColor Yellow
$manifest | ForEach-Object { Write-Host "  $($_ -replace '^\./','')" }

if ($DryRun) {
    Remove-Item $Tarball -Force
    Write-Host "`n[DRY RUN] Nothing was changed on the server." -ForegroundColor Green
    return
}

# --- Back up what is currently live -----------------------------------------
if (-not $NoBackup) {
    Write-Host "`nBacking up live theme..." -ForegroundColor Yellow
    Invoke-Remote "mkdir -p $BackupRoot && cp -a $ThemeDir $BackupRoot/Cabana-$Stamp" | Out-Null
    Write-Host "  -> $BackupRoot/Cabana-$Stamp" -ForegroundColor Green
}

# --- Upload and extract ------------------------------------------------------
Write-Host "`nUploading..." -ForegroundColor Yellow
scp -o BatchMode=yes -q $Tarball "$RemoteAlias`:$RemoteTar"
if ($LASTEXITCODE -ne 0) { throw 'scp failed' }

Write-Host "Extracting..." -ForegroundColor Yellow
Invoke-Remote "tar -xzf $RemoteTar -C $ThemeDir && rm -f $RemoteTar" | Out-Null

Remove-Item $Tarball -Force

# --- Purge caches so changes are actually visible ----------------------------
Write-Host "`nPurging cache..." -ForegroundColor Yellow
$purge = ssh -o BatchMode=yes $RemoteAlias "cd $WpRoot && wp cache flush 2>&1; wp sg purge 2>&1" 2>&1
$purge | ForEach-Object { Write-Host "  $_" }

# --- Verify ------------------------------------------------------------------
Write-Host "`nActive theme:" -ForegroundColor Yellow
ssh -o BatchMode=yes $RemoteAlias "cd $WpRoot && wp theme list --status=active --fields=name,version,status" 2>&1 |
    ForEach-Object { Write-Host "  $_" }

Write-Host "`nDone." -ForegroundColor Green
if (-not $NoBackup) {
    Write-Host "Rollback:  ssh $RemoteAlias `"rm -rf $ThemeDir && cp -a $BackupRoot/Cabana-$Stamp $ThemeDir`"" -ForegroundColor DarkGray
}
