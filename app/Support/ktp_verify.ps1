param(
    [Parameter(Mandatory = $true)]
    [string]$ImagePath
)

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing

$src = New-Object System.Drawing.Bitmap($ImagePath)
try {
    if ($src.PropertyIdList -contains 0x0112) {
        $prop = $src.GetPropertyItem(0x0112)
        if ($prop.Value -and $prop.Value.Length -ge 2) {
            $ori = [BitConverter]::ToUInt16($prop.Value, 0)
            switch ($ori) {
                3 { $src.RotateFlip([System.Drawing.RotateFlipType]::Rotate180FlipNone) }
                6 { $src.RotateFlip([System.Drawing.RotateFlipType]::Rotate90FlipNone) }
                8 { $src.RotateFlip([System.Drawing.RotateFlipType]::Rotate270FlipNone) }
            }
        }
    }

    $w = 240
    $h = 152
    $sw = 480
    $sh = 304
    $bmp = New-Object System.Drawing.Bitmap($w, $h)
    $sbmp = New-Object System.Drawing.Bitmap($sw, $sh)
    $gfx = [System.Drawing.Graphics]::FromImage($bmp)
    $sgfx = [System.Drawing.Graphics]::FromImage($sbmp)
    try {
        $gfx.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::Bilinear
        $gfx.DrawImage($src, 0, 0, $w, $h)
        $sgfx.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::Bilinear
        $sgfx.DrawImage($src, 0, 0, $sw, $sh)
    } finally {
        $gfx.Dispose()
        $sgfx.Dispose()
    }

    $rect = New-Object System.Drawing.Rectangle(0, 0, $w, $h)
    $data = $bmp.LockBits($rect, [System.Drawing.Imaging.ImageLockMode]::ReadOnly, [System.Drawing.Imaging.PixelFormat]::Format24bppRgb)
    $srect = New-Object System.Drawing.Rectangle(0, 0, $sw, $sh)
    $sdata = $sbmp.LockBits($srect, [System.Drawing.Imaging.ImageLockMode]::ReadOnly, [System.Drawing.Imaging.PixelFormat]::Format24bppRgb)
    try {
        $stride = $data.Stride
        $bytes = New-Object byte[]($stride * $h)
        [System.Runtime.InteropServices.Marshal]::Copy($data.Scan0, $bytes, 0, $bytes.Length)
        $sstride = $sdata.Stride
        $sbytes = New-Object byte[]($sstride * $sh)
        [System.Runtime.InteropServices.Marshal]::Copy($sdata.Scan0, $sbytes, 0, $sbytes.Length)
    } finally {
        $bmp.UnlockBits($data)
        $bmp.Dispose()
        $sbmp.UnlockBits($sdata)
        $sbmp.Dispose()
    }
} finally {
    $src.Dispose()
}

function Get-Percentile([double[]]$arr, [double]$q) {
    $copy = [double[]]$arr.Clone()
    [Array]::Sort($copy)
    $i = [Math]::Min($copy.Length - 1, [Math]::Max(0, [int][Math]::Floor($q * ($copy.Length - 1))))
    return $copy[$i]
}

$x0 = [int][Math]::Floor($w * 0.10); $x1 = [int][Math]::Ceiling($w * 0.90)
$y0 = [int][Math]::Floor($h * 0.12); $y1 = [int][Math]::Ceiling($h * 0.88)
$dx0 = [int][Math]::Floor($w * 0.10); $dx1 = [int][Math]::Ceiling($w * 0.68)
$dy0 = [int][Math]::Floor($h * 0.16); $dy1 = [int][Math]::Ceiling($h * 0.86)
$ix0 = [int][Math]::Floor($w * 0.20); $ix1 = [int][Math]::Ceiling($w * 0.64)
$iy0 = [int][Math]::Floor($h * 0.24); $iy1 = [int][Math]::Ceiling($h * 0.78)
$ifx1 = [int][Math]::Ceiling($w * 0.86)
$px0 = [int][Math]::Floor($w * 0.62); $px1 = [int][Math]::Ceiling($w * 0.94)
$py0 = [int][Math]::Floor($h * 0.18); $py1 = [int][Math]::Ceiling($h * 0.84)

$coreCount = ($y1 - $y0) * ($x1 - $x0)
$coreLuma = New-Object double[] $coreCount
$normBrCore = New-Object double[] $coreCount
$normGrCore = New-Object double[] $coreCount
$normBrInnerList = New-Object System.Collections.Generic.List[double]

$idx = 0
$whiteCount = 0
$colorfulCount = 0
$dataCount = 0; $ktpBlueData = 0; $darkInk = 0; $textEdge = 0
$innerCount = 0; $innerBlue = 0
$photoCount = 0; $photoColor = 0

for ($y = $y0; $y -lt $y1; $y++) {
    $rowOff = $y * $stride
    for ($x = $x0; $x -lt $x1; $x++) {
        $off = $rowOff + ($x * 3)
        $b = [double]$bytes[$off]
        $g = [double]$bytes[$off + 1]
        $r = [double]$bytes[$off + 2]

        $l = 0.299 * $r + 0.587 * $g + 0.114 * $b
        $coreLuma[$idx] = $l
        if ($r -gt 235 -and $g -gt 235 -and $b -gt 235) { $whiteCount++ }

        $denom = [Math]::Max(40.0, $l)
        $nbr = ($b - $r) / $denom
        $normBrCore[$idx] = $nbr
        $normGrCore[$idx] = ($g - $r) / $denom
        $idx++

        $maxc = [Math]::Max($r, [Math]::Max($g, $b))
        $minc = [Math]::Min($r, [Math]::Min($g, $b))
        $chroma = $maxc - $minc
        $sat = if ($maxc -gt 0) { $chroma / $maxc } else { 0.0 }
        $val = $maxc / 255.0

        $hue = 0.0
        if ($chroma -gt 0.0001) {
            if ($maxc -eq $r) { $hue = 60.0 * ((($g - $b) / $chroma) % 6.0) }
            elseif ($maxc -eq $g) { $hue = 60.0 * ((($b - $r) / $chroma) + 2.0) }
            else { $hue = 60.0 * ((($r - $g) / $chroma) + 4.0) }
            if ($hue -lt 0.0) { $hue += 360.0 }
        }

        if ($chroma -ge 18.0 -and $sat -ge 0.11 -and $val -ge 0.16) { $colorfulCount++ }
        $cyanPush = ($b - $r) + 0.5 * ($g - $r)
        $isKtpBlue = ($hue -ge 148.0 -and $hue -le 248.0 -and $sat -ge 0.075 -and $chroma -ge 12.0 -and $val -ge 0.25 -and $cyanPush -ge 10.0)

        if ($x -ge $dx0 -and $x -lt $dx1 -and $y -ge $dy0 -and $y -lt $dy1) {
            $dataCount++
            if ($isKtpBlue) { $ktpBlueData++ }
            if ($l -lt 98.0) { $darkInk++ }
            if ($x + 1 -lt $w -and $y + 1 -lt $h) {
                $offR = $off + 3
                $offD = (($y + 1) * $stride) + ($x * 3)
                $lR = 0.299 * $bytes[$offR + 2] + 0.587 * $bytes[$offR + 1] + 0.114 * $bytes[$offR]
                $lD = 0.299 * $bytes[$offD + 2] + 0.587 * $bytes[$offD + 1] + 0.114 * $bytes[$offD]
                if (([Math]::Abs($l - $lR) + [Math]::Abs($l - $lD)) -ge 26.0) { $textEdge++ }
            }
        }
        if ($x -ge $ix0 -and $x -lt $ix1 -and $y -ge $iy0 -and $y -lt $iy1) {
            $innerCount++
            if ($isKtpBlue) { $innerBlue++ }
        }
        if ($x -ge $ix0 -and $x -lt $ifx1 -and $y -ge $iy0 -and $y -lt $iy1) {
            $normBrInnerList.Add($nbr)
        }
        if ($x -ge $px0 -and $x -lt $px1 -and $y -ge $py0 -and $y -lt $py1) {
            $photoCount++
            if ($chroma -ge 16.0 -and $sat -ge 0.13 -and $val -ge 0.16 -and ($hue -le 42.0 -or $hue -ge 320.0 -or ($hue -ge 190.0 -and $hue -le 255.0))) {
                $photoColor++
            }
        }
    }
}

$sumL = 0.0
foreach ($lv in $coreLuma) { $sumL += $lv }
$meanLuma = $sumL / $coreCount
$var = 0.0
foreach ($lv in $coreLuma) { $d = $lv - $meanLuma; $var += $d * $d }
$lumaStd = [Math]::Sqrt($var / $coreCount)

$normSpread = [Math]::Max(
    (Get-Percentile $normBrCore 0.90) - (Get-Percentile $normBrCore 0.10),
    (Get-Percentile $normGrCore 0.90) - (Get-Percentile $normGrCore 0.10)
)
$innerArr = $normBrInnerList.ToArray()
$innerNormSpread = if ($innerArr.Length -gt 0) { (Get-Percentile $innerArr 0.90) - (Get-Percentile $innerArr 0.10) } else { 0.0 }

$sdx0 = [int][Math]::Floor($sw * 0.10); $sdx1 = [int][Math]::Ceiling($sw * 0.68)
$sdy0 = [int][Math]::Floor($sh * 0.16); $sdy1 = [int][Math]::Ceiling($sh * 0.86)
$sluma = New-Object double[] ($sw * $sh)
for ($y = 0; $y -lt $sh; $y++) {
    $ro = $y * $sstride
    for ($x = 0; $x -lt $sw; $x++) {
        $o = $ro + ($x * 3)
        $sluma[$y * $sw + $x] = 0.299 * [double]$sbytes[$o + 2] + 0.587 * [double]$sbytes[$o + 1] + 0.114 * [double]$sbytes[$o]
    }
}
$lapList = New-Object System.Collections.Generic.List[double]
for ($y = [Math]::Max(1, $sdy0); $y -lt [Math]::Min($sh - 1, $sdy1); $y++) {
    for ($x = [Math]::Max(1, $sdx0); $x -lt [Math]::Min($sw - 1, $sdx1); $x++) {
        $c = $sluma[$y * $sw + $x]
        $val = (4.0 * $c) - $sluma[$y * $sw + ($x - 1)] - $sluma[$y * $sw + ($x + 1)] - $sluma[($y - 1) * $sw + $x] - $sluma[($y + 1) * $sw + $x]
        $lapList.Add($val)
    }
}
$lapArr = $lapList.ToArray()
$lapMean = 0.0
foreach ($lv in $lapArr) { $lapMean += $lv }
$lapMean = if ($lapArr.Length -gt 0) { $lapMean / $lapArr.Length } else { 0.0 }
$lapVar = 0.0
foreach ($lv in $lapArr) { $d = $lv - $lapMean; $lapVar += $d * $d }
$lapVar = if ($lapArr.Length -gt 0) { $lapVar / $lapArr.Length } else { 0.0 }

@{
    mean_luma = $meanLuma
    near_white_ratio = $whiteCount / $coreCount
    core_luma_std = $lumaStd
    core_colorful_ratio = $colorfulCount / $coreCount
    ktp_blue_data_ratio = if ($dataCount -gt 0) { $ktpBlueData / $dataCount } else { 0.0 }
    inner_blue_data_ratio = if ($innerCount -gt 0) { $innerBlue / $innerCount } else { 0.0 }
    photo_zone_color_ratio = if ($photoCount -gt 0) { $photoColor / $photoCount } else { 0.0 }
    norm_color_spread = $normSpread
    inner_norm_spread = $innerNormSpread
    text_edge_ratio = if ($dataCount -gt 0) { $textEdge / $dataCount } else { 0.0 }
    sharpness_lap_var = $lapVar
    data_dark_ink_ratio = if ($dataCount -gt 0) { $darkInk / $dataCount } else { 0.0 }
} | ConvertTo-Json -Compress
