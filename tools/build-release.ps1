param(
    [string]$Root = (Split-Path -Parent $PSScriptRoot),
    [string]$OutputDirectory = (Join-Path (Split-Path -Parent $PSScriptRoot) 'releases')
)

$ErrorActionPreference = 'Stop'
$resolvedRoot = (Resolve-Path -LiteralPath $Root).Path
$resolvedOutput = [System.IO.Path]::GetFullPath($OutputDirectory)

& (Join-Path $PSScriptRoot 'check-public-surface.ps1') -Root $resolvedRoot

$tempRoot = Join-Path ([System.IO.Path]::GetTempPath()) ('zej-base-release-' + [guid]::NewGuid().ToString('N'))
$parentStage = Join-Path $tempRoot 'zej-base'
$childStage = Join-Path $tempRoot 'zej-base-demo'

$parentFiles = @(
    '404.php',
    'archive.php',
    'ASSET-LICENSES.md',
    'assets/css/main.css',
    'assets/js/navigation.js',
    'comments.php',
    'footer.php',
    'functions.php',
    'header.php',
    'index.php',
    'languages/zej-base.pot',
    'LICENSE',
    'page.php',
    'readme.txt',
    'search.php',
    'searchform.php',
    'screenshot.png',
    'single.php',
    'style.css',
    'template-parts/content-none.php',
    'template-parts/content-singular.php',
    'template-parts/content.php',
    'theme.json'
)

$childFiles = @(
    'assets/css/demo.css',
    'front-page.php',
    'functions.php',
    'patterns/card-grid.php',
    'patterns/hero.php',
    'patterns/landing-page.php',
    'readme.txt',
    'screenshot.png',
    'style.css',
    'theme.json'
)

try {
    New-Item -ItemType Directory -Path $parentStage -Force | Out-Null
    New-Item -ItemType Directory -Path $childStage -Force | Out-Null
    New-Item -ItemType Directory -Path $resolvedOutput -Force | Out-Null

    foreach ($relativePath in $parentFiles) {
        $source = Join-Path $resolvedRoot $relativePath
        if (-not (Test-Path -LiteralPath $source -PathType Leaf)) {
            throw "Missing parent package file: $relativePath"
        }

        $destination = Join-Path $parentStage $relativePath
        New-Item -ItemType Directory -Path (Split-Path -Parent $destination) -Force | Out-Null
        Copy-Item -LiteralPath $source -Destination $destination
    }

    $childRoot = Join-Path $resolvedRoot 'variants/zej-base-demo'
    foreach ($relativePath in $childFiles) {
        $source = Join-Path $childRoot $relativePath
        if (-not (Test-Path -LiteralPath $source -PathType Leaf)) {
            throw "Missing child package file: $relativePath"
        }

        $destination = Join-Path $childStage $relativePath
        New-Item -ItemType Directory -Path (Split-Path -Parent $destination) -Force | Out-Null
        Copy-Item -LiteralPath $source -Destination $destination
    }
    Copy-Item -LiteralPath (Join-Path $resolvedRoot 'LICENSE') -Destination (Join-Path $childStage 'LICENSE')

    $parentZip = Join-Path $resolvedOutput 'zej-base.zip'
    $childZip = Join-Path $resolvedOutput 'zej-base-demo.zip'

    Compress-Archive -Path $parentStage -DestinationPath $parentZip -Force
    Compress-Archive -Path $childStage -DestinationPath $childZip -Force

    Add-Type -AssemblyName System.IO.Compression.FileSystem
    foreach ($zipPath in @($parentZip, $childZip)) {
        $archive = [System.IO.Compression.ZipFile]::OpenRead($zipPath)
        try {
            $badEntry = $archive.Entries | Where-Object {
                $_.FullName -match '(^|/)(\.git|node_modules|vendor|tools|variants|tests|reports|notes|logs)(/|$)' -or
                $_.FullName -match '\.(bak|old|copy|log|sql|pem|key)$'
            }
            if ($badEntry) {
                throw "Forbidden package entry in $zipPath`: $($badEntry.FullName)"
            }
        }
        finally {
            $archive.Dispose()
        }
    }

    Write-Output "Built $parentZip"
    Write-Output "Built $childZip"
}
finally {
    if (Test-Path -LiteralPath $tempRoot) {
        Remove-Item -LiteralPath $tempRoot -Recurse -Force
    }
}
