#!/usr/bin/env bash
#
# Linux and macOS launcher of the MyClub contributor environment. Only Docker is required.

set -euo pipefail

CONTEXT="${MYCLUB_CONTEXT:-https://github.com/jebissey/MyClub.git#main:docker/contributor}"
DOWNLOADS="$(xdg-user-dir DOWNLOAD 2>/dev/null || echo "$HOME/Downloads")"

docker build -t myclub-contributor "$CONTEXT"
docker run -it --rm --init \
    -p 127.0.0.1:8080:80 \
    -v myclub-contributor-home:/root \
    -v myclub-contributor-work:/work \
    -v "$DOWNLOADS:/root/Downloads" \
    myclub-contributor
