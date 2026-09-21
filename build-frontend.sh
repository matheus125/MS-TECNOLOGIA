#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "${ROOT_DIR}/frontend/quasar"

npm install
npm run build

echo "Build Quasar gerado em frontend/quasar/dist."
