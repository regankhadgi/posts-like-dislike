#!/usr/bin/env bash
set -euo pipefail

export LC_ALL=C
revision=$(svn log --non-interactive --quiet --limit 1 "https://plugins.svn.wordpress.org/$SLUG/" |
  awk '/^r[0-9]+ / { print substr($1, 2) }')

if [[ ! "$revision" =~ ^[0-9]+$ ]]; then
  echo "::error::Could not read the latest plugin SVN revision."
  exit 1
fi

if [[ "$revision" != "${PREVIOUS_REVISION:-}" ]]; then
  echo "revision=$revision" >> "$GITHUB_OUTPUT"
fi
