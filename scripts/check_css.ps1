$path = 'd:\laragon\www\ProjUPK_ProfileSekolah2\public\css\informasi-page.css'
$s = Get-Content $path -Raw
$open = ($s.ToCharArray() | Where-Object { $_ -eq '{' } | Measure-Object).Count
$close = ($s.ToCharArray() | Where-Object { $_ -eq '}' } | Measure-Object).Count
$lines = $s -split "`n"
$missingSemi = ($lines | Where-Object { $_ -match ':' -and $_ -notmatch ';\s*$' -and $_ -notmatch '^\s*/\*' -and $_ -notmatch '^\s*\*' -and $_ -notmatch '^\s*@' } | Measure-Object).Count
Write-Output "open_braces:$open"
Write-Output "close_braces:$close"
Write-Output "missing_semicolons:$missingSemi"