#!/bin/bash

# Script de configuración automatizada para reclutadores/desarrolladores
echo "🏠 Configurando Proyecto- Professional Edition..."

# 1. Variables de Entorno
if [ ! -f .env ]; then
    echo "📄 Generando .env desde plantilla..."
    cp .env.example .env
    # Detectar UID/GID para permisos Docker (Ciberseguridad/Hardening)
    sed -i "s/UID=1000/UID=$(id -u)/" .env
    sed -i "s/GID=1000/GID=$(id -g)/" .env
fi

# 2. Instalación de dependencias (Rápido con pnpm)
echo "📦 Instalando dependencias de Node con pnpm..."
pnpm install

echo "🐘 Instalando dependencias de PHP con Composer..."
docker run --rm -v $(pwd):/app composer install

# 3. Infraestructura
echo "🐳 Levantando contenedores (Nginx, MariaDB, PHP 8.4, Mailpit)..."
docker-compose up -d --build

# 4. Base de Datos
echo "🗄️  Esperando a que MariaDB acepte conexiones..."

# Bucle infinito hasta que mysql responda
# Usamos docker exec para probar la conexión interna
echo "🗄️  Esperando a que MariaDB acepte conexiones..."
MAX_RETRIES=30
COUNT=0

until docker exec as_db mariadb-admin ping -h localhost --silent; do
    echo "⏳ MariaDB iniciando... ($COUNT/$MAX_RETRIES)"
    sleep 2
    COUNT=$((COUNT+1))
    
    if [ $COUNT -ge $MAX_RETRIES ]; then
        echo "❌ Error: MariaDB tardó demasiado en responder."
        exit 1
    fi
done

echo "✅ Base de datos online."
echo "🔄 Importando esquema SQL..."
# Nota: Uso el container_name definido en docker-compose (as_db)
docker exec -i as_db mariadb -u root -p$(grep DB_ROOT_PASSWORD .env | cut -d'=' -f2) ${DB_NAME} < docker/scripts/appsalon_mvc.sql 2>/dev/null

if [ $? -eq 0 ]; then
    echo "✅ Esquema importado correctamente."
else
    echo "⚠️  Nota: Si el esquema ya existía, ignora este error."
fi

# 5. RECLAMACIÓN DE PROPIEDAD TOTAL 
# Este comando asegura que CUALQUIER archivo creado por Docker (vendor, node_modules, logs, etc.)
# pase a ser propiedad de tu usuario actual de forma recursiva.
echo "🔐 Ajustando permisos de usuario en todos los archivos del proyecto..."
sudo chown -R $(id -u):$(id -g) .

echo "✅ Entorno listo en http://localhost"
echo "📧 Mailpit (Email testing) en http://localhost:8025"
