# Contribute to MyClub without being a developer

You describe what you need, Claude writes it, and this tool checks it and sends it to the project.

## Once

1. Create an account on <https://github.com/signup>.
2. Install [Docker Desktop](https://www.docker.com/products/docker-desktop/) and start it.
3. Download one file: [`myclub.bat`](myclub.bat) (Windows) or [`myclub.sh`](myclub.sh) (Linux, macOS),
   using the "Download raw file" button.

## Each time

Double-click `myclub.bat`, or run `bash myclub.sh`. The first start takes several minutes: it signs you in
to GitHub, forks MyClub to your account and clones it. Then follow the menu:

1. Start a new module.
2. Copy the request into <https://claude.ai> and describe your need. Claude needs code execution with
   network access to GitHub. Download the `.patch` file into your usual download folder.
3. Apply the patch. All checks run. If they fail, send `myclub-log.txt` to Claude and apply the new patch.
4. Preview on <http://localhost:8080>, then send your module. A maintainer reviews it.

To correct a module already sent, apply a new patch and send it again: the pull request is updated.

Your copy of MyClub and your GitHub sign-in are kept in two Docker volumes
(`myclub-contributor-work` and `myclub-contributor-home`).
