#!/usr/bin/env bash
# HR Dive Article API – cURL example
# Usage: PILOTERR_API_KEY=your-key ./article.sh
set -euo pipefail

curl -sS --fail-with-body -G "https://api.piloterr.com/v2/hrdive/article" \
  -H "x-api-key: ${PILOTERR_API_KEY}" \
  --data-urlencode query=https://www.hrdive.com/news/employees-are-staying-at-their-jobs-longer-as-hiring-and-quitting-slow/876444/
