$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$exe = Join-Path $PSScriptRoot 'tailwindcss.exe'
Set-Location $root

# Readable CSS for editing/debugging. Do not pass --minify.
& $exe -i '.\assets\css\src\input.css' -o '.\assets\css\theme.css' -c '.\tailwind.config.js'

Write-Host "Built readable assets/css/theme.css"
Write-Host "Edit source styles in assets/css/src/input.css, then re-run this script."
