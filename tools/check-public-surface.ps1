param(
    [string]$Root = (Split-Path -Parent $PSScriptRoot)
)

$ErrorActionPreference = 'Stop'
$resolvedRoot = (Resolve-Path -LiteralPath $Root).Path

$forbiddenFiles = Get-ChildItem -LiteralPath $resolvedRoot -File -Recurse |
    Where-Object {
        $_.FullName -notmatch '[\\/]\.git[\\/]' -and
        $_.FullName -notmatch '[\\/]vendor[\\/]' -and
        (
            $_.Name -match '\.(bak|old|copy|log|sql|pem|key)$' -or
            $_.Name -match '\.(m\d+bak|r\d+bak|fixbak|hero-bak)$'
        )
    }

if ($forbiddenFiles) {
    $forbiddenFiles.FullName | ForEach-Object { Write-Error "Forbidden artifact: $_" }
    exit 1
}

$publicCode = Get-ChildItem -LiteralPath $resolvedRoot -File -Recurse -Include *.php,*.js |
    Where-Object {
        $_.FullName -notmatch '[\\/]\.git[\\/]' -and
        $_.FullName -notmatch '[\\/]vendor[\\/]' -and
        $_.FullName -notmatch '[\\/]tools[\\/]'
    }

$forbiddenPatterns = @(
    'smtp_pass',
    'phpmailer_init',
    'Content-Security-Policy',
    'head_code',
    'body_open_code',
    'footer_code',
    'login attempt',
    'file_put_contents',
    'add_meta_box',
    'wp_ajax_',
    'HTTP_HOST',
    'REMOTE_ADDR',
    'focusgdt',
    'salonaccelerator',
    'Adri Varga',
    'Jodie'
)

foreach ($pattern in $forbiddenPatterns) {
    $match = $publicCode | Select-String -SimpleMatch $pattern
    if ($match) {
        $match | ForEach-Object {
            Write-Error "Forbidden public-surface pattern '$pattern': $($_.Path):$($_.LineNumber)"
        }
        exit 1
    }
}

$themeJsonFiles = @(
    Join-Path $resolvedRoot 'theme.json'
    Join-Path $resolvedRoot 'variants/zej-base-demo/theme.json'
)

foreach ($themeJson in $themeJsonFiles) {
    Get-Content -Raw -LiteralPath $themeJson | ConvertFrom-Json | Out-Null
}

$parentHeader = Get-Content -Raw -LiteralPath (Join-Path $resolvedRoot 'style.css')
$childHeader = Get-Content -Raw -LiteralPath (Join-Path $resolvedRoot 'variants/zej-base-demo/style.css')

if ($parentHeader -notmatch 'License:\s+GNU General Public License v2 or later') {
    throw 'Parent theme GPL header is missing.'
}

if ($childHeader -notmatch 'Template:\s+zej-base') {
    throw 'Demo child theme does not declare the ZEJ Base parent.'
}

$navigationCss = Get-Content -Raw -LiteralPath (Join-Path $resolvedRoot 'assets/css/main.css')
$navigationJs = Get-Content -Raw -LiteralPath (Join-Path $resolvedRoot 'assets/js/navigation.js')

if ($navigationCss -notmatch '(?s)\.primary-navigation__toggle\s*\{[^}]*display:\s*none') {
    throw 'The navigation toggle must be hidden by default on desktop.'
}

if (
    $navigationCss -notmatch '(?s)@media\s*\(max-width:\s*48rem\).*?\.zej-js\s+\.primary-navigation__toggle\s*\{[^}]*display:\s*inline-flex' -or
    $navigationJs -notmatch "matchMedia\( '\(max-width: 48rem\)' \)"
) {
    throw 'The small-screen navigation toggle contract is incomplete.'
}

Write-Output 'Public surface check passed.'
