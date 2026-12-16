# ReciclaTek — Reciclaje Tecnológico

Solución web basada en contenedores Docker para la gestión de una empresa de reciclaje de tecnología (solo material electrónico). Proyecto final del curso de virtualización ligera y contenedores.

**Repositorio Git:** https://github.com/aquilespalazuelos-png/reciclatek

---

## 📐 [Ver diagrama de flujo de la aplicación](ARQUITECTURA.md)

## 📋 Descripción

ReciclaTek es una aplicación web que permite:

- Presentar el material **electrónico** que la empresa recicla (procesadores, tarjetas, RAM, celulares, chips, etc.).
- Mostrar una **lista de precios** real (150 materiales importados con foto y precio) que se lee desde la base de datos.
- Ofrecer un **cotizador en línea** que suma el valor estimado del material y guarda cada cotización.
- Recibir mensajes de contacto de los visitantes.
- Ofrecer un **chat en vivo** entre visitantes y administrador.
- Registrar la actividad del sitio (visitas, IP, navegador).
- Administrar todo mediante un **panel protegido** con pestañas de: mensajes de contacto, chat, cotizaciones, precios (editables) y visitas.

---

## 🏗️ Arquitectura

La solución está compuesta por **5 contenedores** orquestados con Docker Compose:

| Servicio | Imagen / Build | Puerto | Función |
|---|---|---|---|
| `reciclatek_php` | Build (`Dockerfile`) PHP 8.2 + Apache | 80, 443 | Servidor web y lógica PHP |
| `reciclatek_mysql` | `mysql:8.4` | 3306 (interno) | Base de datos |
| `reciclatek_phpmyadmin` | `phpmyadmin:5` | 8080 | Administración de BD (pide login) |
| `reciclatek_proftpd` | Build (`Dockerfile`) | 21, 30000-30009 | Servidor FTP |
| `reciclatek_sftp` | `atmoz/sftp` | 2222 | Servidor SFTP |

Todos se comunican a través de la red **bridge** `reciclatek_network`.

### Diagrama de arquitectura

Ver `diagrama.txt` (ASCII), `diagrama_arquitectura.png` (imagen) o abrir `debian/public_html/diagrama.php` (diagrama Mermaid interactivo) una vez desplegado.

---

## 📁 Estructura del proyecto

```
proyecto reciclatek/
├── docker-compose.yml        # Orquestación de los 5 servicios
├── Dockerfile                # Imagen PHP + Apache + ProFTPD + SSL
├── .env                      # Credenciales (no versionado)
├── .env.example              # Plantilla de credenciales
├── debian.fimaz.net.conf     # VirtualHost Apache (HTTP + HTTPS)
├── proftpd.conf              # Configuración del FTP
├── my.cnf                    # Configuración de MySQL
├── php.ini                   # Configuración de PHP
├── apache/                   # Configuración Apache
├── ssh-keys/                 # Llaves SSH del servidor SFTP
├── debian/public_html/       # Código web (sitio)
│   ├── index.php             # Inicio (hero + carrusel + secciones)
│   ├── precios.php           # Lista de precios (desde BD, con buscador)
│   ├── cotizador.php         # Cotizador (desde BD, guarda cotizaciones)
│   ├── nosotros.php          # Nosotros + mapa
│   ├── faq.php               # Preguntas frecuentes
│   ├── contacto.php          # Formulario de contacto
│   ├── electronica.php       # Detalle de electrónica
│   ├── admin.php             # Panel protegido (login) con pestañas
│   ├── admin_chat.php        # Chat del administrador (login propio)
│   ├── chat_api.php          # API del chat
│   ├── conexion.php          # Conexión PDO a MySQL + crea tablas
│   ├── procesar_mensaje.php  # Guarda mensajes de contacto
│   ├── prueba_pdo.php        # Panel de monitoreo (log de visitas)
│   ├── respaldo.php          # Genera backups (SQL + sitio)
│   ├── diagrama.php          # Diagrama Mermaid interactivo
│   ├── includes/             # header.php, footer.php (chat + lightbox),
│   │                         # precios_seed.php, imagenes_full.php
│   ├── css/                  # Hoja de estilos
│   └── img/                  # Imágenes (logo, componentes, emex, home)
└── mysql-data/               # Volumen persistente de MySQL (no versionado)
```

---

## 🗄️ Base de datos

Base de datos `debian` con **5 tablas** (se crean automáticamente en `conexion.php`):

| Tabla | Contenido |
|---|---|
| `log_actividad` | Registro de visitas (IP, host, método, URL, navegador) |
| `chat_mensajes` | Mensajes del chat en vivo |
| `mensajes_contacto` | Mensajes del formulario de contacto |
| `precios` | 150 materiales con precio, categoría, unidad e imagen |
| `cotizaciones` | Cotizaciones guardadas (fecha, IP, items JSON, total) |

Las tablas de **precios** se llenan automáticamente desde `includes/precios_seed.php`
(150 materiales tomados de referencia de E-Mex) si la tabla está vacía.

---

## 🔎 Cómo funciona el sitio

### Inicio (`index.php`)
- **Hero** con carrusel automático de fotos de componentes (cambia cada 3.5 s).
- Secciones: "¿Cuál te toca?", "¿Tu equipo todavía sirve?", "¿Por qué elegirnos?", "Así de fácil te pagamos" y una banda de cierre.

### Precios (`precios.php`)
- Lista los **150 materiales** agrupados por categoría, con miniatura, descripción y precio.
- **Buscador** que filtra en tiempo real por nombre o descripción y muestra "Mostrando X de 150".
- Al hacer clic en una miniatura se abre un **lightbox** con la foto original en grande.

### Cotizador (`cotizador.php`)
- Lee los precios desde la tabla `precios`.
- El usuario ingresa cantidades y el **total se calcula solo** (JavaScript).
- Botón **"Guardar cotización"** → guarda en `cotizaciones` (items en JSON y total).
- Tiene **buscador** para filtrar materiales.

### Panel de administración (`admin.php`)
Protegido con login (`aquiles` / `1234`). Pestañas:
- **📩 Mensajes de contacto** — formulario de contacto.
- **💬 Chat** — conversaciones con visitantes.
- **🧾 Cotizaciones** — historial de cotizaciones guardadas.
- **💰 Precios** — edición de precios de los 150 productos (se guarda en MySQL).
- **📊 Visitas** — últimas 30 visitas.
- **🔗 Accesos** — enlaces rápidos a chat admin, monitoreo, diagrama, respaldo y phpMyAdmin.

### Chat (`admin_chat.php`)
Panel de chat con login propio (`debian` / `debian`).

### Otros
- `respaldo.php` genera un ZIP del sitio y un ZIP del volcado SQL.
- `prueba_pdo.php` muestra el monitoreo de visitas.
- `diagrama.php` muestra el diagrama de arquitectura.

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
| Precios | http://reciclatek.local/precios.php | — |
| Cotizador | http://reciclatek.local/cotizador.php | — |
| Nosotros | http://reciclatek.local/nosotros.php | — |
| FAQ | http://reciclatek.local/faq.php | — |
| Contacto | http://reciclatek.local/contacto.php | — |
| Panel admin | http://reciclatek.local/admin.php | aquiles / 1234 |
| Panel chat admin | http://reciclatek.local/admin_chat.php | debian / debian |
| phpMyAdmin | http://reciclatek.local:8080 | debian / debian |
| FTP | ftp://reciclatek.local:21 | debian / debian |
| SFTP | sftp://reciclatek.local:2222 | debian / debian |

> Para resolver `reciclatek.local`, agrega a tu archivo `hosts`:
> `192.168.100.34 reciclatek.local`

---

## 🔒 Medidas de seguridad implementadas

1. **Credenciales por variables de entorno** (`.env`), no hardcodeadas.
2. **Login con contraseña hasheada** (bcrypt) en el panel de administración.
3. **Consultas preparadas (PDO)** contra inyección SQL.
4. **Escapado de salida HTML** contra XSS en el chat.
5. **Validación de `session_id`** en la API del chat.
6. **Sin fuga de información**: errores de BD no se muestran al visitante.
7. **phpMyAdmin sín auto-login**: pide usuario y contraseña cada vez.

---

## ✅ Pruebas funcionales realizadas

- [x] Página principal carga correctamente (HTTP 200).
- [x] Precios leídos desde la BD (150 materiales) con buscador.
- [x] Cotizador suma y guarda cotizaciones en la BD.
- [x] Panel admin con pestañas y edición de precios (reflejada en MySQL).
- [x] Formulario de contacto guarda mensajes.
- [x] Chat en vivo funciona (visitante ↔ admin).
- [x] Registro de visitas funciona (tabla `log_actividad`).
- [x] phpMyAdmin, FTP y SFTP accesibles.
- [x] HTTPS responde con certificado autofirmado.
- [x] Login del panel admin bloquea accesos no autorizados.
- [x] Buscador de materiales y lightbox de imágenes.

---

## 👥 Autores

Equipo de trabajo del proyecto final — curso de virtualización ligera y contenedores Docker.

---

## 🔗 Repositorio

Código fuente disponible en: https://github.com/aquilespalazuelos-png/reciclatek
