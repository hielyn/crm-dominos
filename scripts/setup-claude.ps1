# Cai moi truong Claude Code cho do an CRM Domino's (Windows).
# Chay tu thu muc goc cua repo:
#   powershell -ExecutionPolicy Bypass -File scripts\setup-claude.ps1
# Tuy chon:
#   -SkipCua        khong cai cua-driver (dieu khien ung dung Windows)
#   -SkipClaudeMem  khong cai runtime cho plugin claude-mem (Bun + worker)
#   -SkipOdooKey    khong hoi API key Odoo Online
param(
    [switch]$SkipCua,
    [switch]$SkipClaudeMem,
    [switch]$SkipOdooKey
)

$ErrorActionPreference = 'Stop'

function Write-Step($msg) { Write-Host "`n==> $msg" -ForegroundColor Cyan }
function Test-Cmd($name) { [bool](Get-Command $name -ErrorAction SilentlyContinue) }

# 1. uv / uvx: chay MCP odoo-dominos (goi mcp-server-odoo)
Write-Step 'Kiem tra uv / uvx'
if (Test-Cmd 'uvx') {
    Write-Host "Da co: $((Get-Command uvx).Source)"
} elseif (Test-Cmd 'winget') {
    winget install --id astral-sh.uv -e --accept-source-agreements --accept-package-agreements
} elseif (Test-Cmd 'python') {
    python -m pip install --user uv
    $scripts = python -c "import sysconfig; print(sysconfig.get_path('scripts', 'nt_user'))"
    $userPath = [Environment]::GetEnvironmentVariable('Path', 'User')
    if ($userPath -notlike "*$scripts*") {
        [Environment]::SetEnvironmentVariable('Path', "$userPath;$scripts", 'User')
        Write-Host "Da them $scripts vao PATH (cap user)."
    }
} else {
    Write-Warning 'Khong co winget hay python. Cai uv thu cong: https://docs.astral.sh/uv/getting-started/installation/'
}

# 2. cua-driver: MCP dieu khien ung dung Windows
if (-not $SkipCua) {
    Write-Step 'Cai cua-driver'
    $cua = Join-Path $env:LOCALAPPDATA 'Programs\Cua\cua-driver\bin\cua-driver.exe'
    if (Test-Path $cua) {
        Write-Host "Da co: $(& $cua --version)"
    } else {
        Write-Host 'Trinh cai se tao tac vu tu chay luc dang nhap (co hop thoai UAC) va tu noi vao Claude Code.'
        Invoke-RestMethod 'https://raw.githubusercontent.com/trycua/cua/main/libs/cua-driver/scripts/install.ps1' | Invoke-Expression
    }
}

# 3. claude-mem: plugin bo nho, can Bun + worker
if (-not $SkipClaudeMem) {
    Write-Step 'Cai runtime cho claude-mem'
    if (-not (Test-Cmd 'bun')) {
        if (Test-Cmd 'winget') {
            winget install --id Oven-sh.Bun -e --accept-source-agreements --accept-package-agreements
        } else {
            Write-Warning 'Chua co Bun. Cai: powershell -c "irm https://bun.sh/install.ps1 | iex"'
        }
    }
    if (Test-Cmd 'npx') {
        Write-Host 'Chay: npx claude-mem install (lam theo cau hoi tren man hinh)'
        npx claude-mem install
    } else {
        Write-Warning 'Chua co Node.js (npx). Cai Node LTS roi chay: npx claude-mem install'
    }
}

# 4. API key Odoo Online cho MCP odoo-online
if (-not $SkipOdooKey) {
    Write-Step 'API key Odoo Online'
    Write-Host 'Lay key: https://uit-crm-dominos-pizza.odoo.com > avatar > Tuy chon cua toi > Bao mat > Create API Key'
    $s = Read-Host 'Dan API key (ky tu se an, Enter de bo qua)' -AsSecureString
    $k = [Runtime.InteropServices.Marshal]::PtrToStringBSTR([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s))
    if ([string]::IsNullOrWhiteSpace($k)) {
        Write-Host 'Bo qua. Co the chay lai script sau.'
    } else {
        [Environment]::SetEnvironmentVariable('ODOO_ONLINE_API_KEY', $k.Trim(), 'User')
        Write-Host "Da luu ODOO_ONLINE_API_KEY (do dai $($k.Trim().Length) ky tu)."
    }
}

Write-Step 'Xong'
Write-Host 'Khoi dong lai app Claude, mo thu muc repo nay, tin cay thu muc va dong y cai cac plugin/MCP duoc hoi.'
