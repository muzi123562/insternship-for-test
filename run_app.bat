@echo off
title LeadGen AI Engine - Starting...
echo.
echo ============================================
echo   LeadGen AI Engine - Starting Up...
echo ============================================
echo.
echo Please wait while the app loads...

cd /d "c:\xampp\htdocs\project for internship"

:: Wait 3 seconds then open browser
timeout /t 3 /nobreak > nul
start "" "http://localhost:8501"

:: Now start the streamlit server
C:\Users\HP\.local\bin\uv.exe run streamlit run app/main.py --server.headless true --server.port 8501

pause
