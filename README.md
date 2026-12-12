# ReciclaTek — Reciclaje Tecnológico

Solución web basada en contenedores Docker para la gestión de una empresa de reciclaje de tecnología. Proyecto final del curso de virtualización ligera y contenedores.

**Repositorio Git:** https://github.com/aquilespalazuelos-png/reciclatek

---

## 📋 Descripción

ReciclaTek es una aplicación web que permite:

- Presentar los materiales que la empresa recicla (electrónica, metales, plásticos, residuos).
- Recibir mensajes de contacto de los visitantes.
- Ofrecer un chat en vivo entre visitantes y administrador.
- Registrar la actividad del sitio (visitas, IP, navegador).
- Administrar todo mediante un panel protegido con contraseña.

---

## 🏗️ Arquitectura

La solución está compuesta por **5 contenedores** orquestados con Docker Compose:

| Servicio | Imagen / Build | Puerto | Función |
|---|---|---|---|
| `reciclatek_php` | Build (`Dockerfile`) PHP 8.2 + Apache | 80, 443 | Servidor web y lógica PHP |
| `reciclatek_mysql` | `mysql:8.4` | 3306 (interno) | Base de datos |
| `reciclatek_phpmyadmin` | `phpmyadmin:5` | 8080 | Administración de BD |
| `reciclatek_proftpd` | Build (`Dockerfile`) | 21, 30000-30009 | Servidor FTP |
| `reciclatek_sftp` | `atmoz/sftp` | 2222 | Servidor SFTP |

Todos se comunican a través de la red **bridge** `reciclatek_network`.

### Diagrama de arquitectura

Ver `diagrama.txt` (ASCII) o abrir `debian/public_html/diagrama.php` (diagrama Mermaid interactivo) una vez desplegado.

---

## 📁 Estructura del proyecto

```
proyecto reciclatek/
├── docker-compose.yml        # Orquestación de los 5 servicios
├── Dockerfile                # Imagen PHP + Apache + ProFTPD
├── .env                      # Credenciales (no versionado)
├── .env.example              # Plantilla de credenciales
├── debian.fimaz.net.conf     # VirtualHost Apache (HTTP + HTTPS)
├── proftpd.conf              # Configuración del FTP
├── my.cnf                    # Configuración de MySQL
├── php.ini                   # Configuración de PHP
├── apache/                   # Configuración Apache
├── ssh-keys/                 # Llaves SSH del servidor SFTP
├── debian/public_html/       # Código web (sitio)
│   ├── index.php
│   ├── contacto.php
│   ├── nosotros.php
│   ├── admin.php             # Panel protegido (login)
│   ├── admin_chat.php        # Chat del administrador
│   ├── chat_api.php          # API del chat
│   ├── conexion.php          # Conexión PDO a MySQL
│   ├── procesar_mensaje.php  # Guarda mensajes de contacto
│   ├── respaldo.php          # Genera backups (SQL + sitio)
│   ├── includes/             # header.php y footer.php
│   ├── css/                  # Hojas de estilo
│   └── img/                  # Imágenes del sitio
└── mysql-data/               # Volumen persistente de MySQL (no versionado)
```

---

## 🚀 Despliegue

### Requisitos

- Docker Engine y Docker Compose.
- Puertos libres: 80, 443, 8080, 21, 2222, 30000-30009.

### Pasos

```bash
# 1. Copiar las credenciales de ejemplo
cp .env.example .env

# 2. Construir y levantar todos los servicios
docker compose up -d --build

# 3. Verificar el estado
docker compose ps
```

### Acceso

| Recurso | URL | Credenciales |
|---|---|---|
| Sitio web | http://reciclatek.local | — |
| HTTPS | https://reciclatek.local | (certificado autofirmado) |
| phpMyAdmin | http://reciclatek.local:8080 | debian / debian |
| Panel admin | http://reciclatek.local/admin.php | aquiles / 1234 |
| FTP | ftp://reciclatek.local:21 | debian / debian |
| SFTP | sftp://reciclatek.local:2222 | debian / debian |

> Para resolver `reciclatek.local`, agrega a tu archivo `hosts`:
> `192.168.100.34 reciclatek.local`

---

## 🗄️ Base de datos

Base de datos `debian` con 3 tablas:

- **`log_actividad`** — registro de visitas (IP, host, método, URL, navegador).
- **`chat_mensajes`** — mensajes del chat en vivo.
- **`mensajes_contacto`** — mensajes del formulario de contacto.

Las tablas se crean automáticamente (`CREATE TABLE IF NOT EXISTS`) en `conexion.php`.

### Respaldo

`debian/public_html/respaldo.php` genera un ZIP con el volcado SQL y un ZIP del sitio completo. Los backups se guardan en `debian/public_html/backups/`.

---

## 🔒 Medidas de seguridad implementadas

1. **Credenciales por variables de entorno** (`.env`), no hardcodeadas.
2. **Login con contraseña hasheada** (bcrypt) en el panel de administración.
3. **Consultas preparadas (PDO)** contra inyección SQL.
4. **Escapado de salida HTML** contra XSS en el chat.
5. **Validación de `session_id`** en la API del chat.
6. **Sin fuga de información**: errores de BD no se muestran al visitante.

---

## ✅ Pruebas funcionales realizadas

- [x] Página principal carga correctamente (HTTP 200).
- [x] Formulario de contacto guarda mensajes.
- [x] Chat en vivo funciona (visitante ↔ admin).
- [x] Registro de visitas funciona (tabla `log_actividad`).
- [x] phpMyAdmin accesible.
- [x] FTP y SFTP operativos.
- [x] HTTPS responde con certificado autofirmado.
- [x] Login del panel admin bloquea accesos no autorizados.

---

## 👥 Autores

Equipo de trabajo del proyecto final — curso de virtualización ligera y contenedores Docker.

---

## 🔗 Repositorio

Código fuente disponible en: https://github.com/aquilespalazuelos-png/reciclatek
