# Jalankan dari PowerShell setelah Apache dan MySQL aktif.
# Ulangi 3 skenario Postman (baca data, ID tidak ada, tanpa API key).
$base = 'http://localhost/api'
$log = Join-Path $PSScriptRoot 'hasil-curl.txt'
"Pengujian cURL - $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')" | Set-Content $log
'=== 02 GET semua buku - harapan 200 ===' | Tee-Object -FilePath $log -Append
curl.exe -sS -i "$base/buku.php" -H "X-API-Key: abc123" 2>&1 | Tee-Object -FilePath $log -Append
'=== 06 GET ID tidak ada - harapan 404 ===' | Tee-Object -FilePath $log -Append
curl.exe -sS -i "$base/buku.php?id=999" -H "X-API-Key: abc123" 2>&1 | Tee-Object -FilePath $log -Append
'=== 09 GET tanpa API key - harapan 401 ===' | Tee-Object -FilePath $log -Append
curl.exe -sS -i "$base/buku.php" 2>&1 | Tee-Object -FilePath $log -Append

