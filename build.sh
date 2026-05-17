#!/bin/bash

# =================================================
# BUILD SCRIPT - DevSprinters Landing
# Minifica y concatena CSS/JS para producción
# =================================================

echo "🚀 DevSprinters Build Script"
echo "=============================="

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Directorios
CSS_DIR="assets/css"
JS_DIR="assets/js"
BUILD_DIR="assets/build"

# Crear directorio build si no existe
mkdir -p $BUILD_DIR

echo ""
echo "${YELLOW}📦 Concatenando archivos CSS...${NC}"

# CSS Crítico (Above the Fold): hero, navbar, variables, base
cat $CSS_DIR/modules/_variables.css \
    $CSS_DIR/modules/_base.css \
    $CSS_DIR/modules/_animations.css \
    $CSS_DIR/modules/_navbar.css \
    $CSS_DIR/modules/_hero-modern.css \
    $CSS_DIR/modules/_hero-particles.css \
    $CSS_DIR/modules/_hero-conversion.css \
    > $BUILD_DIR/critical.bundle.css

echo "${GREEN}✓ CSS crítico concatenado: critical.bundle.css${NC}"

# CSS No-Crítico (Below the Fold): secciones restantes
cat $CSS_DIR/modules/_problem.css \
    $CSS_DIR/modules/_solution-v2.css \
    $CSS_DIR/modules/_services-v2.css \
    $CSS_DIR/modules/_trust.css \
    $CSS_DIR/modules/_trust-summit.css \
    $CSS_DIR/modules/_testimonials.css \
    $CSS_DIR/modules/_faq.css \
    $CSS_DIR/modules/_qualify-fit.css \
    $CSS_DIR/modules/_urgency.css \
    $CSS_DIR/modules/_footer.css \
    $CSS_DIR/modules/_whatsapp.css \
    $CSS_DIR/modules/_divisores.css \
    > $BUILD_DIR/deferred.bundle.css

echo "${GREEN}✓ CSS diferido concatenado: deferred.bundle.css${NC}"

# Bundle completo (ya no se usa en producción, solo referencia)
# cat $BUILD_DIR/critical.bundle.css \
#     $BUILD_DIR/deferred.bundle.css \
#     > $BUILD_DIR/styles.bundle.css
# echo "${GREEN}✓ CSS completo concatenado: styles.bundle.css${NC}"

echo ""
echo "${YELLOW}📦 Concatenando archivos JavaScript...${NC}"

# Concatenar JS (excepto critical.js que va por separado)
cat $JS_DIR/app.js \
    $JS_DIR/form-validation.js \
    $JS_DIR/faq.js \
    $JS_DIR/solution-animations.js \
    $JS_DIR/hero-modern.js \
    $JS_DIR/portal-particles.js \
    > $BUILD_DIR/app.bundle.js

echo "${GREEN}✓ JS concatenado: app.bundle.js${NC}"

# Copiar critical.js (no se concatena)
cp $JS_DIR/critical.js $BUILD_DIR/critical.js
echo "${GREEN}✓ Critical JS copiado${NC}"

echo ""
echo "${YELLOW}🗜️  Minificando CSS...${NC}"

# Función para minificar CSS
minify_css() {
  local input=$1
  local output=$2
  local label=$3

  if npx --yes lightningcss-cli --minify "$input" -o "$output" 2>/dev/null; then
    sed -i 's/-webkit-backdrop-filter:\([^;}]*\)/backdrop-filter:\1;-webkit-backdrop-filter:\1/g' "$output"
    echo "${GREEN}✓ $label minificado con lightningcss${NC}"
  else
    sed -e 's/\/\*[^*]*\*\///g' \
        -e 's/^[[:space:]]*//g' \
        -e 's/[[:space:]]*$//g' \
        -e '/^$/d' \
        "$input" > "$output"
    echo "${GREEN}✓ $label minificado con sed fallback${NC}"
  fi
}

minify_css $BUILD_DIR/critical.bundle.css $BUILD_DIR/critical.min.css "CSS crítico"
minify_css $BUILD_DIR/deferred.bundle.css $BUILD_DIR/deferred.min.css "CSS diferido"
# styles.min.css ya no se usa en producción (reemplazado por critical + deferred split)
# minify_css $BUILD_DIR/styles.bundle.css $BUILD_DIR/styles.min.css "CSS completo"

echo ""
echo "${YELLOW}🗜️  Minificando JS...${NC}"

# Intentar minificación con terser (mejor resultado)
if npx --yes terser $BUILD_DIR/app.bundle.js --compress --mangle -o $BUILD_DIR/app.min.js 2>/dev/null; then
  echo "${GREEN}✓ app.min.js minificado con terser${NC}"
else
  echo "${YELLOW}⚠ terser no disponible, usando sed como fallback${NC}"
  sed -e '/^[[:space:]]*\/\//d' \
      -e 's/\/\*[^*]*\*\///g' \
      $BUILD_DIR/app.bundle.js > $BUILD_DIR/app.min.js
  echo "${GREEN}✓ app.min.js minificado con sed${NC}"
fi

if npx --yes terser $BUILD_DIR/critical.js --compress --mangle -o $BUILD_DIR/critical.min.js 2>/dev/null; then
  echo "${GREEN}✓ critical.min.js minificado con terser${NC}"
else
  echo "${YELLOW}⚠ terser no disponible, usando sed como fallback${NC}"
  sed -e '/^[[:space:]]*\/\//d' \
      -e 's/\/\*[^*]*\*\///g' \
      $BUILD_DIR/critical.js > $BUILD_DIR/critical.min.js
  echo "${GREEN}✓ critical.min.js minificado con sed${NC}"
fi

echo ""
echo "${YELLOW}📊 Estadísticas de build:${NC}"

# Mostrar tamaños
echo ""
echo "CSS:"
ls -lh $BUILD_DIR/*.css | awk '{print "  " $9 ": " $5}'

echo ""
echo "JavaScript:"
ls -lh $BUILD_DIR/*.js | awk '{print "  " $9 ": " $5}'

echo ""
echo "${GREEN}✅ Build completado exitosamente!${NC}"
echo ""
echo "${YELLOW}💡 Para usar en producción:${NC}"
echo "   1. Reemplaza styles.css por build/styles.min.css"
echo "   2. Reemplaza critical.js por build/critical.min.js"
echo "   3. Reemplaza otros JS por build/app.min.js"
echo ""
