@echo off
echo Setting up Node.js environment...
set "PATH=C:\laragon\bin\nodejs\node-v22.12.0-win-x64;%PATH%"

echo Current Node Version:
node -v

echo Starting Application...
npm run all
pause
