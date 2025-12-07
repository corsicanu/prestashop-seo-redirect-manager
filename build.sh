#!/bin/bash
# Build script to create release ZIP

VERSION=${1:-1.0.0}
OUTPUT="seoredirectmanager-v${VERSION}.zip"

echo "Building version ${VERSION}..."

# Create clean build
zip -r "$OUTPUT" . \
  -x "*.git*" \
  -x "*.github*" \
  -x "build.sh" \
  -x "setup.sh" \
  -x "docs/*" \
  -x "*.md" \
  -x "LICENSE" \
  -x "*.zip"

echo "✅ Created: $OUTPUT"
echo "📦 Ready for distribution!"
