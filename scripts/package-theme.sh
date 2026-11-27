#!/bin/sh
set -eu
repo_dir=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
version=$(awk '/^Version:/ { print $2; exit }' "$repo_dir/theme/bricks-mortgages/style.css")
archive="bricks-mortgages-preview-$version.zip"
output="$repo_dir/release"
work_dir=$(mktemp -d)
trap 'rm -r "$work_dir"' EXIT

mkdir -p "$output"
(
  cd "$repo_dir/theme"
  zip -q -r -X "$work_dir/$archive" bricks-mortgages -x '*/.DS_Store'
)
mv "$work_dir/$archive" "$output/$archive"
(
  cd "$output"
  shasum -a 256 "$archive" > "$archive.sha256"
  shasum -a 256 -c "$archive.sha256"
)
