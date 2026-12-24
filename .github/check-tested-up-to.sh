#!/usr/bin/env bash
set -euo pipefail

latest=$(curl -fsS --retry 2 --max-time 20 https://api.wordpress.org/core/stable-check/1.0/ |
  jq -er 'to_entries[] | select(.value == "latest") | .key')
if [[ ! "$latest" =~ ^([0-9]+\.[0-9]+)(\.[0-9]+)?$ ]]; then
  echo "::error::Could not identify a single stable WordPress release."
  exit 1
fi

expected=${BASH_REMATCH[1]}
tested=$(sed -nE 's/^Tested up to:[[:space:]]*([^[:space:]]+)[[:space:]]*$/\1/p' readme.txt)
if [[ "$tested" != "$expected" ]]; then
  echo "::error file=readme.txt::Test on WordPress $latest and set Tested up to: $expected before publishing."
  exit 1
fi
echo "Tested up to $tested matches WordPress $latest."
