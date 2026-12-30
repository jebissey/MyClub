#!/usr/bin/env bash
#
# Move a patch from the download folder to the MyClub root, apply it,
# then run the pre-commit checks and the route tests.
#
# Usage: ./dev/tools/ApplyPatch.sh [patch-file]
#   patch-file  Path, or file name in the download folder.
#               Default: the most recent *.patch file of the download folder.

set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
DOWNLOAD_DIR="$(xdg-user-dir DOWNLOAD 2>/dev/null || echo "$HOME/Downloads")"

step() {
    printf '\n\033[1m==> %s\033[0m\n' "$1"
}

fail() {
    printf '\n\033[1;31mERROR: %s\033[0m\n' "$1" >&2
    exit 1
}

find_latest_patch() {
    local file latest=""
    for file in "$DOWNLOAD_DIR"/*.patch; do
        [[ -f "$file" ]] || continue
        if [[ -z "$latest" || "$file" -nt "$latest" ]]; then
            latest="$file"
        fi
    done
    echo "$latest"
}

if [[ $# -gt 0 ]]; then
    source_file="$1"
    [[ -f "$source_file" ]] || source_file="$DOWNLOAD_DIR/$1"
else
    source_file="$(find_latest_patch)"
fi
[[ -f "$source_file" ]] || fail "No patch found (download folder: $DOWNLOAD_DIR)."

patch_file="$PROJECT_DIR/$(basename "$source_file")"

step "Moving $(basename "$source_file") to $PROJECT_DIR"
if [[ ! "$source_file" -ef "$patch_file" ]]; then
    mv -- "$source_file" "$patch_file"
fi

cd "$PROJECT_DIR"

step "Checking the patch"
git apply --check -- "$patch_file" || fail "The patch does not apply. Nothing was modified."

step "Applying the patch"
git apply -- "$patch_file"

step "Running BeforeCommit.sh"
bash ./dev/tools/BeforeCommit.sh || fail "BeforeCommit.sh failed. The patch remains applied."

step "Running FlightRouteTester.php"
php dev/test/FlightRouteTester.php || fail "FlightRouteTester.php failed. The patch remains applied."

step "Done: patch applied and all checks passed."