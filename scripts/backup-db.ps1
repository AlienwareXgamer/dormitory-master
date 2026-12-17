param(
    [string]$BackupDir = ".\backups"
)

if (-not (Test-Path $BackupDir)) {
    New-Item -ItemType Directory -Path $BackupDir -Force | Out-Null
}

$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$sqlitePath = ".\database\database.sqlite"

if (Test-Path $sqlitePath) {
    $dest = Join-Path $BackupDir "dormitory_sqlite_$timestamp.sqlite"
    Copy-Item $sqlitePath $dest
    Write-Output "SQLite backup created: $dest"
} else {
    Write-Error "SQLite database not found at $sqlitePath"
}
