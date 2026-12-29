@echo off
rem Windows launcher of the MyClub contributor environment. Only Docker Desktop is required.

if "%MYCLUB_CONTEXT%"=="" set "MYCLUB_CONTEXT=https://github.com/jebissey/MyClub.git#main:docker/contributor"

docker build -t myclub-contributor "%MYCLUB_CONTEXT%"
if not errorlevel 1 docker run -it --rm --init -p 127.0.0.1:8080:80 -v myclub-contributor-home:/root -v myclub-contributor-work:/work -v "%USERPROFILE%\Downloads:/root/Downloads" myclub-contributor
pause
