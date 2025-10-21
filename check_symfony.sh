#!/bin/bash

echo "🔍 Verificando entorno Symfony..."

# 1. Verifica que vendor/autoload.php existe
if [ ! -f vendor/autoload.php ]; then
  echo "❌ vendor/autoload.php no encontrado. Ejecuta composer install."
  exit 1
fi

# 2. Verifica que el autoload responde
php -r "require 'vendor/autoload.php'; echo '✅ Autoload OK\n';" || {
  echo "❌ Error en autoload. Revisa composer.json y dependencias."
  exit 1
}

# 3. Verifica que .env existe y contiene DATABASE_URL
if ! grep -q "DATABASE_URL=" .env; then
  echo "❌ DATABASE_URL no definido en .env"
  exit 1
fi

# 4. Verifica conexión a la base de datos
echo "🔗 Probando conexión a la base de datos..."
php bin/console doctrine:query:sql "SELECT 1" --env=prod || {
  echo "❌ Symfony no puede conectar con la base de datos. Revisa DATABASE_URL."
  exit 1
}

# 5. Verifica que el kernel responde
echo "⚙️ Probando arranque del kernel..."
php -d display_errors=1 bin/console list --env=prod || {
  echo "❌ El kernel no responde. Puede haber un bundle o listener roto."
  exit 1
}

# 6. Verifica rutas registradas
echo "📦 Rutas registradas:"
php bin/console debug:router --env=prod | grep -E '^/api' || echo "⚠️ No se encontraron rutas /api"

# 7. Verifica servicios
echo "🧩 Servicios registrados:"
php bin/console debug:container --env=prod | head -n 20

# 8. Muestra logs recientes
echo "📄 Logs recientes:"
tail -n 30 var/log/prod.log 2>/dev/null || echo "⚠️ No hay logs en var/log/prod.log"

echo "✅ Verificación completa."
