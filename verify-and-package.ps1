$ErrorActionPreference='Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$root=$PSScriptRoot
$samples=@(Get-ChildItem (Join-Path $root 'download') -File | Where-Object {$_.Extension -in '.csv','.xlsx','.docx','.pdf'})
if($samples.Count -ne 12 -or @($samples | Where-Object Length -eq 0).Count){throw 'Sample count or size failed'}
foreach($f in $samples){
 if($f.Extension -eq '.csv'){$b=[IO.File]::ReadAllBytes($f.FullName);if($b[0] -ne 239 -or $b[1] -ne 187 -or $b[2] -ne 191){throw 'CSV BOM'};$rows=@(Import-Csv -LiteralPath $f.FullName -Encoding UTF8);if($rows.Count -ne 5 -or @($rows[0].PSObject.Properties).Count -ne 6){throw 'CSV structure'};foreach($r in $rows){if($r.金額 -notmatch '^\d+$' -or $r.仕訳日 -notmatch '^2026/\d{2}/\d{2}$'){throw 'CSV data'}}}
 if($f.Extension -in '.xlsx','.docx'){$z=[IO.Compression.ZipFile]::OpenRead($f.FullName);try{if(-not $z.GetEntry('[Content_Types].xml') -or -not $z.GetEntry('_rels/.rels')){throw 'OOXML structure'};foreach($entry in $z.Entries){if($entry.FullName -match '\.(xml|rels)$'){$reader=[IO.StreamReader]::new($entry.Open());try{[xml]$xml=$reader.ReadToEnd()}finally{$reader.Dispose()}}};if($f.Extension -eq '.xlsx' -and -not $z.GetEntry('xl/worksheets/sheet1.xml')){throw 'worksheet missing'};if($f.Extension -eq '.docx' -and -not $z.GetEntry('word/document.xml')){throw 'document missing'}}finally{$z.Dispose()}}
 if($f.Extension -eq '.pdf'){$s=[IO.File]::ReadAllText($f.FullName,[Text.Encoding]::ASCII);if(-not $s.StartsWith('%PDF-1.4') -or $s -notmatch 'startxref\n(\d+)\n%%EOF' -or $s.Substring([int]$Matches[1],4) -ne 'xref'){throw 'PDF structure'}}
 $expected=if($f.BaseName.EndsWith('202610')){'2026/11/01 09:00:00'}elseif($f.BaseName.EndsWith('202611')){'2026/12/01 09:00:00'}else{'2026/12/08 09:00:00'};if($f.LastWriteTime.ToString('yyyy/MM/dd HH:mm:ss') -ne $expected){throw 'Timestamp'}
}
foreach($name in 'codex開発指示.txt','dotデモ指示.txt'){if(!(Test-Path -LiteralPath (Join-Path $root $name))){throw 'Prompt missing'}}
New-Item -ItemType Directory -Force (Join-Path $root 'dist') | Out-Null
$out=Join-Path $root 'dist/dot-test.zip'
$stream=[IO.File]::Open($out,[IO.FileMode]::Create)
try{$zip=[IO.Compression.ZipArchive]::new($stream,[IO.Compression.ZipArchiveMode]::Create,$false,[Text.Encoding]::UTF8);try{
 $items=@('index.php','config.php','common.php','files.php','download.php','logout.php','.htaccess','codex開発指示.txt','dotデモ指示.txt','assets/style.css','assets/app.js','download/.htaccess','logs/.htaccess') + @($samples | ForEach-Object {'download/'+$_.Name})
 foreach($item in $items){$path=Join-Path $root $item;$entry=$zip.CreateEntry($item,[IO.Compression.CompressionLevel]::Optimal);$entry.LastWriteTime=[DateTimeOffset](Get-Item -LiteralPath $path -Force).LastWriteTime;$source=[IO.File]::OpenRead($path);$dest=$entry.Open();try{$source.CopyTo($dest)}finally{$dest.Dispose();$source.Dispose()}}
}finally{$zip.Dispose()}}finally{$stream.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($out);try{foreach($item in $items){if(-not $zip.GetEntry($item)){throw "ZIP missing $item"}};if($zip.Entries.Count -ne 25){throw 'ZIP unexpected count'}}finally{$zip.Dispose()}
'PASS: 12 nonempty samples, CSV BOM/schema/data, OOXML ZIP/XML, PDF signature/xref, timestamps, prompt presence, deployment ZIP entries.'
Get-FileHash -Algorithm SHA256 $out | Format-List
Get-Item $out | Select-Object Length
