#!/usr/bin/env sh
set -eu

REPO_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
MODULE_NAME="webolineholidaynotice"
VERSION="1.3.2"
BUILD_DIR="${REPO_DIR}/build"
ARCHIVE_PATH="${REPO_DIR}/${MODULE_NAME}-${VERSION}.zip"
MODULE_DIR="${REPO_DIR}/${MODULE_NAME}"

rm -f "$REPO_DIR/${MODULE_NAME}-"*.zip

if [ ! -d "$MODULE_DIR" ]; then
    echo "Erreur: dossier module introuvable: $MODULE_DIR" >&2
    exit 1
fi

mkdir -p "$BUILD_DIR"

(
    cd "$REPO_DIR"
    zip -rq "$ARCHIVE_PATH" "$MODULE_NAME" \
        -x "*.DS_Store" \
        -x "__MACOSX/*" \
        -x "$MODULE_NAME/.git/*" \
        -x "$MODULE_NAME/vendor/*" \
        -x "$MODULE_NAME/build/*" \
        -x "$MODULE_NAME/.idea/*" \
        -x "$MODULE_NAME/.vscode/*" \
        -x "$MODULE_NAME/notice.json" \
        -x "$MODULE_NAME/notice.json.tmp" \
        -x "$MODULE_NAME/.htaccess"
)

if [ ! -f "$ARCHIVE_PATH" ]; then
    echo "Erreur: l'archive n'a pas ete creee." >&2
    exit 1
fi

echo "$ARCHIVE_PATH"
