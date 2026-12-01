$path = 'd:\laragon\www\ProjUPK_ProfileSekolah2\public\css\informasi-page.css'
$lines = Get-Content $path
for ($i = 0; $i -lt $lines.Length; $i++) {
    $line = $lines[$i]
    if ($line -match ':' -and $line -notmatch ';\s*$' -and $line -notmatch '^\s*/\*' -and $line -notmatch '^\s*\*' -and $line -notmatch '^\s*@') {
        Write-Output ("Line $($i+1): $line")
    }
}