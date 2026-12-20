#!/bin/sh
set -e

mkdir -p /srv/public/uploads /srv/public/templates

if [ -d /app/.output/public/templates ]; then
  node -e "
const fs = require('fs');
const path = require('path');
const src = '/app/.output/public/templates';
const dst = '/srv/public/templates';
function copyMissing(s, d) {
  fs.mkdirSync(d, { recursive: true });
  for (const entry of fs.readdirSync(s, { withFileTypes: true })) {
    const sp = path.join(s, entry.name);
    const dp = path.join(d, entry.name);
    if (entry.isDirectory()) copyMissing(sp, dp);
    else if (!fs.existsSync(dp)) fs.copyFileSync(sp, dp);
  }
}
copyMissing(src, dst);
"
fi

echo 'Frontend starting on 0.0.0.0:3000...'
exec node /app/.output/server/index.mjs
