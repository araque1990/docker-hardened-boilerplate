# 🛡️ Docker Hardened Boilerplate (MVC Professional Edition)

> **Infraestructura de desarrollo web segura, modular y agnóstica.**
> Diseñada con principios de "Security by Default", aislamiento de redes y automatización de entorno.

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Hardened-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Nginx](https://img.shields.io/badge/Nginx-Alpine-009639?style=for-the-badge&logo=nginx&logoColor=white)
![Security](https://img.shields.io/badge/Security-OWASP-red?style=for-the-badge&logo=security)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

## 📖 Sobre el Proyecto

Este repositorio no es solo un entorno de desarrollo; es una **arquitectura base de ingeniería de software** preparada para escalar.

A diferencia de las configuraciones estándar de Docker, este boilerplate implementa **Aislamiento de Redes (Network Isolation)** y gestión de usuarios **Non-Root**, resolviendo los problemas clásicos de permisos en Linux y cerrando vectores de ataque comunes en el despliegue de aplicaciones web.

### 🚀 Características Clave

* **🔒 Aislamiento de Red Total:** La Base de Datos vive en una red `backend` privada. El servidor web (Nginx) vive en una red `frontend`. Nginx **no tiene ruta física** para comunicarse con la base de datos, previniendo ataques directos.
* **🐧 Gestión de Permisos Nativa (UID/GID):** Los contenedores detectan automáticamente el usuario del sistema host (Linux/WSL). Adiós a los archivos creados por `root` que no puedes borrar.
* **⚡ Stack Moderno & Agnostico:**
    * **Backend:** PHP 8.4 FPM (Intercambiable por Node, Rust, Go).
    * **Data:** MariaDB 11.4 (Isolated).
    * **Proxy:** Nginx Alpine (Lightweight Proxy).
* **🛠️ Automatización (`dev.sh`):** Script de control maestro que gestiona el ciclo de vida, healthchecks de base de datos y limpieza de caché.
* **🧩 Arquitectura MVC Desacoplada:** Separación estricta entre Lógica (`/app`) y Presentación (`/views`).

---

## 🏗️ Arquitectura de Red (Defense in Depth)

```mermaid
graph LR
    User((Internet)) -->|Port 80| Nginx[Nginx Proxy]
    
    subgraph Frontend Network
    Nginx -->|FastCGI| App[App Container]
    end
    
    subgraph Backend Network
    App -->|TCP 3306| DB[(MariaDB)]
    App -->|SMTP| Mail[Mailpit]
    end
    
    %% Security Barrier
    Nginx -.->|❌ Blocked| DB
```

⚡ Inicio Rápido (Quick Start)
Este proyecto incluye un script de automatización (dev.sh) que elimina la complejidad de los comandos de Docker.

1. Requisitos
Docker & Docker Compose.

Linux / macOS / WSL2.

2. Instalación
# 1. Clonar el repositorio
git clone [https://github.com/araque1990/docker-hardened-boilerplate.git](https://github.com/araque1990/docker-hardened-boilerplate.git)
cd docker-hardened-boilerplate

# 2. Despliegue Automatizado
./dev.sh

El script dev.sh se encargará automáticamente de:

Crear el archivo .env inyectando tu UID/GID local.

Instalar dependencias (Composer/NPM).

Levantar los contenedores.

Realizar un Healthcheck inteligente esperando a que la Base de Datos esté lista.

3. Acceso
Web App: http://localhost

Email Testing (Mailpit): http://localhost:8025

🛠️ Guía para Nuevos Proyectos (Boilerplate Workflow)
Si vas a utilizar este repositorio como base para iniciar un nuevo proyecto, sigue estos pasos para desligarlo del historial y personalizarlo:

1. Definición del Stack Tecnológico
Antes de levantar nada, decide el lenguaje del backend en docker-compose.yml:

Para PHP (Default): Mantén la configuración actual.

Para Node.js/Rust: Cambia la carpeta docker/php por docker/node, ajusta el Dockerfile y el puerto en Nginx.

2. Configuración de Entorno
Copia el archivo de ejemplo y define las variables de entorno
cp .env.example .env

Nota: Revisa el archivo .env para cambiar el APP_NAME y evitar conflictos de nombres de contenedores con otros proyectos.

3. Limpieza de Git (Desligar historial)
Si quieres que tu nuevo proyecto empiece con un historial limpio:
rm -rf .git

git init
git add .
git commit -m "Initial commit from Hardened Boilerplate"

🔄 Mantenimiento (Estrategia Upstream)
Si prefieres mantener la conexión con este "Esqueleto Maestro" para recibir futuras mejoras de seguridad (ej: parches en el Dockerfile o Nginx):

1. Configura el remoto base (solo la primera vez):
git remote add upstream [https://github.com/araque1990/docker-hardened-boilerplate.git](https://github.com/araque1990/docker-hardened-boilerplate.git)

2. Para traer las mejoras de seguridad a tu proyecto derivado:
git fetch upstream
git merge upstream/main --allow-unrelated-histories
📂 Estructura del Proyecto
Plaintext

├── app/                 # Lógica de Negocio (Backend Agnostic)
│   ├── Core/            # Núcleo del Framework
│   ├── Controllers/     # Controladores (Vacío por defecto)
│   └── Models/          # Modelos de Datos (Vacío por defecto)
├── views/               # Capa de Presentación (HTML/Templates)
├── docker/              # Infraestructura como Código (IaC)
│   ├── nginx/           # Configuración de Proxy
│   ├── php/             # Configuración de Runtime y Límites
│   └── scripts/         # Scripts SQL de autoadministración
├── public/              # Entry Point (index.php)
├── dev.sh               # Herramienta de Automatización CLI
└── docker-compose.yml   # Orquestador de Servicios
🛡️ Estándares de Seguridad
Este boilerplate sigue las mejores prácticas de OWASP para infraestructura:

Least Privilege: Los procesos corren con el usuario de menor privilegio posible.

Network Segmentation: La base de datos es invisible desde el exterior.

Environment Isolation: Las credenciales nunca se suben al repositorio.

👤 Autor
Desarrollado con ❤️ y obsesión por la seguridad. Cristian Araque