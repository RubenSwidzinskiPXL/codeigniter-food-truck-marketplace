param()

$viewPath = (Resolve-Path (Join-Path $PSScriptRoot '..\..\codeigniter\app\Views\chat_view.php')).Path
$assertScript = (Resolve-Path (Join-Path $PSScriptRoot 'assert-contains.ps1')).Path

& $assertScript -Target $viewPath -MustContain @(
    'surface-card',
    'Conversation',
    'Send a message'
)
