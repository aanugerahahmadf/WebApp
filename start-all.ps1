# start-all.ps1 - nyalakan semua layanan (PHP 8.6 + PostgreSQL + AI-Core REST/gRPC WSL + Laravel + PHP gRPC)
$ErrorActionPreference = 'Continue'
$www = 'C:\Users\Nnoeccell\Laragon\www'

$PHP   = 'C:\Users\Nnoeccell\Laragon\bin\php\php-8.6-nts-Win32-vs18-x64-latest\php.exe'
$PGCTL = 'C:\Users\Nnoeccell\Laragon\bin\postgresql\postgresql\bin\pg_ctl.exe'
$PGDATA = 'C:\Users\Nnoeccell\Laragon\data\postgresql'

# Kunci internal bersama: harus sama dengan AI_CORE_API_KEY di AI-Core/.env
$env:AI_CORE_API_KEY = 'wfd-local-ai-core-key'
$env:AI_CORE_ALLOWED_ORIGINS = 'http://127.0.0.1:8000,http://10.0.2.2:8000,http://192.168.100.2:8000'
$env:LARAVEL_APP_URL = 'http://127.0.0.1:8000'
$env:GRPC_PORT = '15051'

# 1) PostgreSQL
& $PGCTL -D $PGDATA -l "$PGDATA.log" -o '-p 5432' start 2>$null

# 2) AI-Core di WSL: REST :5000 + GraphQL :5001 + gRPC :15052 (satu proses)
Start-Process -FilePath 'wsl.exe' -ArgumentList '-d','Ubuntu-26.04','-e','bash','-lc',
  "cd /mnt/c/Users/Nnoeccell/Laragon/www/AI-Core; exec env PYTHONPATH=/mnt/c/Users/Nnoeccell/Laragon/www/AI-Core FLASK_HOST=0.0.0.0 FLASK_PORT=5000 AI_CORE_API_KEY=$env:AI_CORE_API_KEY AI_CORE_ALLOWED_ORIGINS=$env:AI_CORE_ALLOWED_ORIGINS AI_CORE_GRPC_HOST=0.0.0.0 AI_CORE_GRPC_ALLOW_INSECURE_PUBLIC=true AI_CORE_GRPC_PORT=15052 LARAVEL_APP_URL=$env:LARAVEL_APP_URL /home/nnoeccell/aicore-venv/bin/python -m src.run_all" `
  -WindowStyle Hidden

# 3) Laravel (PHP 8.6, web + API di port 8000)
Start-Process -FilePath $PHP -ArgumentList 'artisan','serve','--host=0.0.0.0','--port=8000' `
  -WorkingDirectory "$www\WebApp" -WindowStyle Hidden

# 4) PHP gRPC server untuk mobile (wedding.user.v1, port 15051)
Start-Process -FilePath $PHP -ArgumentList 'app/Grpc/server.php' `
  -WorkingDirectory "$www\WebApp" -WindowStyle Hidden

Write-Host 'Menunggu layanan naik...'
Start-Sleep -Seconds 12

Write-Host 'Laravel ping   : ' ((Invoke-RestMethod http://127.0.0.1:8000/api/ping -TimeoutSec 10 -ErrorAction SilentlyContinue).status)
Write-Host 'Laravel GraphQL: ' ((Invoke-RestMethod http://127.0.0.1:8000/graphql -Method Post -ContentType 'application/json' -Body '{"query":"{ __typename }"}' -TimeoutSec 10 -ErrorAction SilentlyContinue).data.__typename)
Write-Host 'AI-Core health : ' ((Invoke-RestMethod http://127.0.0.1:5000/health -TimeoutSec 20 -ErrorAction SilentlyContinue).status)
Write-Host 'Chain CBIR     : ' ((Invoke-RestMethod http://127.0.0.1:8000/api/cbir/health -TimeoutSec 25 -ErrorAction SilentlyContinue).message)
