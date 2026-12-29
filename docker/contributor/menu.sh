#!/usr/bin/env bash
#
# Interactive menu for MyClub contributors. Runs inside the contributor container.

set -uo pipefail

UPSTREAM="jebissey/MyClub"
PROJECT_DIR="/work/MyClub"
DOWNLOAD_DIR="/root/Downloads"
CHECKED_FLAG="$PROJECT_DIR/.git/myclub-checked"
ERROR_LOG="$DOWNLOAD_DIR/myclub-log.txt"
SITE_URL="http://localhost:8080"

info() { printf '\n\033[1m==> %s\033[0m\n' "$1"; }
die() { printf '\n\033[1;31mERROR: %s\033[0m\n' "$1" >&2; exit 1; }

confirm() {
    local answer
    read -r -p "$1 [y/N] " answer
    [[ "$answer" == [yY] ]]
}

current_branch() { git -C "$PROJECT_DIR" branch --show-current; }

require_module_branch() {
    [[ "$(current_branch)" == module/* ]] || die "Start a module first (choice 1)."
}

install_dependencies() {
    composer --working-dir="$PROJECT_DIR/WebSite" install --no-interaction --quiet
}

first_time_setup() {
    if ! gh auth status >/dev/null 2>&1; then
        info "Sign in to GitHub: open the address shown below and type the code"
        gh auth login --hostname github.com --git-protocol https --web
    fi
    gh auth setup-git

    if [[ ! -d "$PROJECT_DIR/.git" ]]; then
        info "Forking and cloning MyClub"
        (cd /work && gh repo fork "$UPSTREAM" --clone)
    fi

    local login id
    login="$(gh api user --jq .login)"
    id="$(gh api user --jq .id)"
    git -C "$PROJECT_DIR" config user.name "$login"
    git -C "$PROJECT_DIR" config user.email "$id+$login@users.noreply.github.com"

    # Downloaded patches are moved into the project folder: never commit them
    grep -qxF '*.patch' "$PROJECT_DIR/.git/info/exclude" \
        || echo '*.patch' >> "$PROJECT_DIR/.git/info/exclude"

    info "Installing dependencies"
    install_dependencies
}

start_site() {
    (cd "$PROJECT_DIR/WebSite" \
        && PHP_CLI_SERVER_WORKERS=4 php -S 0.0.0.0:80 ../dev/router.php >/tmp/myclub-server.log 2>&1) &
    # The first request creates the site database, which the route tests require
    curl --silent --output /dev/null --retry 10 --retry-connrefused --retry-delay 1 http://localhost/ || true
}

# Throws away local changes and starts again from the latest official version
reset_to_upstream() {
    git fetch upstream
    git reset --hard upstream/main
    git clean -fd
    rm -f "$CHECKED_FLAG"
}

new_module() {
    local name branch
    read -r -p "Short name of your module (for example: book-loans): " name
    branch="module/$(echo "$name" | tr '[:upper:]' '[:lower:]' | tr -cs 'a-z0-9' '-' | sed 's/^-//;s/-$//')"
    [[ "$branch" != "module/" ]] || die "The name is empty."

    if [[ -n "$(git status --porcelain)" ]]; then
        confirm "Unsent changes will be lost. Continue?" || return 0
    fi
    reset_to_upstream
    git switch -C "$branch" upstream/main
    info "Module '$branch' is ready. Now ask Claude (choice 2)."
}

show_request() {
    info "Copy this request into https://claude.ai and describe your module"
    cat /usr/local/share/myclub/PROMPT.md
}

apply_patch() {
    require_module_branch

    local patch
    patch="$(find "$DOWNLOAD_DIR" -maxdepth 1 -name '*.patch' -printf '%T@ %p\n' | sort -rn | head -n 1 | cut -d' ' -f2-)"
    [[ -n "$patch" ]] || die "No .patch file in your download folder."
    confirm "Apply $(basename "$patch")?" || return 0

    # Each patch from Claude is complete, so it replaces the previous attempt
    reset_to_upstream
    install_dependencies

    if bash dev/tools/ApplyPatch.sh "$patch" 2>&1 | tee "$ERROR_LOG"; then
        touch "$CHECKED_FLAG"
        info "All checks passed. Try your module on $SITE_URL, then send it (choice 4)."
    else
        die "Something failed. Give Claude the file myclub-log.txt (download folder) and ask for a new complete patch."
    fi
}

send_pull_request() {
    require_module_branch
    [[ -f "$CHECKED_FLAG" ]] || die "Apply a patch that passes all the checks first (choice 3)."

    local branch login title description
    branch="$(current_branch)"
    login="$(gh api user --jq .login)"
    read -r -p "Title of your contribution: " title
    [[ -n "$title" ]] || die "The title is empty."
    read -r -p "What does it do, in one sentence: " description

    git add -A
    git diff --cached --quiet || git commit -m "$title"
    # A corrected version replaces the previous one in the same pull request
    git push --force-with-lease -u origin "$branch"

    if [[ -n "$(gh pr list --repo "$UPSTREAM" --head "$branch" --author "$login" --json url --jq '.[].url')" ]]; then
        info "Your pull request has been updated."
    else
        gh pr create --repo "$UPSTREAM" --base main --head "$login:$branch" \
            --title "$title" --body "$description"
    fi
}

# Any failing step stops here: the message of the failing command is on screen
set -e
first_time_setup
set +e
start_site
cd "$PROJECT_DIR" || die "Project folder not found."

while true; do
    cat <<MENU

===== MyClub contributor - current work: $(current_branch) =====
  1) Start a new module
  2) Show the request to send to Claude
  3) Apply the patch received from Claude
  4) Send my module (pull request)
  0) Quit
Preview of the site: $SITE_URL
MENU
    read -r -p "Your choice: " choice || break
    case "$choice" in
        1) action=new_module ;;
        2) action=show_request ;;
        3) action=apply_patch ;;
        4) action=send_pull_request ;;
        0) break ;;
        *) continue ;;
    esac
    # A subshell so that a failing action returns to the menu
    (set -e; "$action")
done
