$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$root = $PSScriptRoot
$utf8 = [Text.UTF8Encoding]::new($false)
$bom = [Text.UTF8Encoding]::new($true)
function Make-Zip($path, $entries) {
  $stream = [IO.File]::Open($path,[IO.FileMode]::Create)
  try { $zip = [IO.Compression.ZipArchive]::new($stream,[IO.Compression.ZipArchiveMode]::Create)
    try { foreach($key in $entries.Keys) { $entry=$zip.CreateEntry($key); $writer=[IO.StreamWriter]::new($entry.Open(),$utf8); try {$writer.Write($entries[$key])} finally {$writer.Dispose()} } } finally {$zip.Dispose()}
  } finally {$stream.Dispose()}
}
foreach($month in 10..12) {
 $ym="2026$month"; $folder=Join-Path $root 'download'
 $csv="仕訳日,伝票番号,借方科目,貸方科目,金額,摘要`r`n2026/$month/01,100001,売掛金,売上高,550000,商品販売`r`n2026/$month/02,100002,通信費,普通預金,33000,通信料金`r`n2026/$month/05,100003,普通預金,売掛金,550000,売掛金回収`r`n2026/$month/10,100004,仕入高,買掛金,220000,商品仕入`r`n2026/$month/25,100005,給料手当,普通預金,850000,給与支払`r`n"
 [IO.File]::WriteAllText((Join-Path $folder "仕訳明細_$ym.csv"),$csv,$bom)
 $rows='<row r="1"><c r="A1" t="inlineStr"><is><t>売上日</t></is></c><c r="B1" t="inlineStr"><is><t>商品名</t></is></c><c r="C1" t="inlineStr"><is><t>数量</t></is></c><c r="D1" t="inlineStr"><is><t>単価</t></is></c><c r="E1" t="inlineStr"><is><t>売上金額</t></is></c></row>'
 foreach($i in 2..6){$amount=$i*1000;$rows+="<row r=`"$i`"><c r=`"A$i`" t=`"inlineStr`"><is><t>2026/$month/0$($i-1)</t></is></c><c r=`"B$i`" t=`"inlineStr`"><is><t>商品 $i</t></is></c><c r=`"C$i`"><v>$i</v></c><c r=`"D$i`"><v>1000</v></c><c r=`"E$i`"><v>$amount</v></c></row>"}
 $xlsx=@{'[Content_Types].xml'='<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>'; '_rels/.rels'='<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>'; 'xl/workbook.xml'='<?xml version="1.0"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Sales" sheetId="1" r:id="rId1"/></sheets></workbook>'; 'xl/_rels/workbook.xml.rels'='<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>'; 'xl/worksheets/sheet1.xml'="<?xml version=`"1.0`" encoding=`"UTF-8`"?><worksheet xmlns=`"http://schemas.openxmlformats.org/spreadsheetml/2006/main`"><sheetData>$rows</sheetData></worksheet>"}
 Make-Zip (Join-Path $folder "売上実績_$ym.xlsx") $xlsx
 $doc=@{'[Content_Types].xml'='<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>'; '_rels/.rels'='<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>'; 'word/document.xml'="<?xml version=`"1.0`" encoding=`"UTF-8`"?><w:document xmlns:w=`"http://schemas.openxmlformats.org/wordprocessingml/2006/main`"><w:body><w:p><w:r><w:t>業務報告書 2026年$month 月</w:t></w:r></w:p><w:p><w:r><w:t>架空の業務報告です。今月の業務は予定どおり完了しました。</w:t></w:r></w:p><w:sectPr/></w:body></w:document>"}
 Make-Zip (Join-Path $folder "業務報告書_$ym.docx") $doc
 $content="BT /F1 18 Tf 50 780 Td (Monthly Report - 2026/$month) Tj 0 -35 Td /F1 11 Tf (Fictional sample data. Operations completed as planned.) Tj ET"
 $objects=@('<< /Type /Catalog /Pages 2 0 R >>','<< /Type /Pages /Kids [3 0 R] /Count 1 >>','<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>','<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',"<< /Length $($content.Length) >>`nstream`n$content`nendstream")
 $pdf="%PDF-1.4`n";$offsets=@(0);for($i=0;$i -lt $objects.Count;$i++){ $offsets+= $pdf.Length; $pdf+="$($i+1) 0 obj`n$($objects[$i])`nendobj`n" };$xref=$pdf.Length;$pdf+="xref`n0 6`n0000000000 65535 f `n";foreach($offset in $offsets[1..5]){$pdf+=('{0:D10} 00000 n ' -f $offset)+"`n"};$pdf+="trailer`n<< /Size 6 /Root 1 0 R >>`nstartxref`n$xref`n%%EOF`n"
 [IO.File]::WriteAllText((Join-Path $folder "月次報告書_$ym.pdf"),$pdf,[Text.Encoding]::ASCII)
 $stamp=if($month -eq 10){[datetime]'2026-11-01 09:00:00'}elseif($month -eq 11){[datetime]'2026-12-01 09:00:00'}else{[datetime]'2026-12-08 09:00:00'}
 Get-ChildItem -LiteralPath $folder -File | Where-Object {$_.Name -like "*$ym*"} | ForEach-Object {$_.LastWriteTime=$stamp}
}
