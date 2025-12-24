# Script Sinkronisasi PesonaNusantara ke XAMPP htdocs
# Gunakan: .\sync-to-htdocs.ps1

param(
    [string]$destination = "C:\xampp\htdocs\PesonaNusantara"
)

$source = Get-Location
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "SYNC DIMULAI - $timestamp" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan

# Cek apakah destination ada
if (!(Test-Path $destination)) {
    Write-Host "[ERROR] Folder htdocs tidak ditemukan: $destination" -ForegroundColor Red
    Write-Host "Pastikan XAMPP sudah terinstall atau ubah path destination" -ForegroundColor Yellow
    exit 1
}

# Sinkronisasi files
Write-Host "`n[SYNC] Menyalin file dari $source ke $destination..." -ForegroundColor Cyan

try {
    # Copy semua file kecuali folder/file yang tidak perlu
    robocopy "$source" "$destination" /E /XD ".git" "vendor" "node_modules" ".vscode" /XF "sync-to-htdocs.ps1" ".gitignore" /NS /NC /NFL /NDL | Out-Null
    
    Write-Host "[SYNC] Ok - Sinkronisasi file berhasil!" -ForegroundColor Green
    Write-Host "[BERHASIL] Perubahan kode sudah disalin ke XAMPP" -ForegroundColor Green
    
    Write-Host "`n[INFO] Akses aplikasi Anda di: http://localhost/PesonaNusantara" -ForegroundColor Yellow
    Write-Host "[INFO] Pastikan Apache dan MySQL di XAMPP sudah running" -ForegroundColor Yellow
    
    Write-Host "`n========================================" -ForegroundColor Cyan
    Write-Host "SYNC SELESAI" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Cyan
    
    exit 0
}
catch {
    Write-Host "[ERROR] Gagal menyinkronisasi" -ForegroundColor Red
    exit 1
}
