# Script to update Blade files to use external JS/CSS files

$basePath = "C:\xampp\htdocs\doctor\resources\views"

# 1. Update doctors/create.blade.php
$file = "$basePath\doctors\create.blade.php"
$content = Get-Content $file -Raw
$content = $content -replace "@push\('scripts'\)`r`n<script>`r`n.*?function removeDegree", "@push('scripts')`r`n    @vite(['resources/js/pages/doctors-create.js'])`r`n@endpush`r`n`r`n<script>`r`n// Degree functions loaded via doctors-create.js`r`nfunction removeDegree"
Set-Content $file -Value $content -NoNewline

# 2. Update doctors/edit.blade.php
$file = "$basePath\doctors\edit.blade.php"
$content = Get-Content $file -Raw
$oldString = "@push('scripts')`r`n<script>`r`nlet degreeCount"
$newString = "@push('scripts')`r`n    @vite(['resources/js/pages/doctors-edit.js'])`r`n@endpush`r`n`r`n@push('scripts')`r`n<script>`r`n// Degree functions loaded via doctors-edit.js`r`nlet degreeCount"
$content = $content -replace [regex]::Escape($oldString), $newString
Set-Content $file -Value $content -NoNewline

Write-Output "Blade files updated successfully!"
