# 🔑 Credenciales y accesos del Proyecto — ReciclaTek

Documento con todas las contraseñas y direcciones necesarias para operar y evaluar el proyecto.

---

## 1. Páginas del sitio (para entrar desde el navegador)

| Página | Dirección | Credenciales |
|---|---|---|
| Inicio | `http://reciclatek.local` | — |
| Precios | `http://reciclatek.local/precios.php` | — |
| Cotizador | `http://reciclatek.local/cotizador.php` | — |
| Nosotros | `http://reciclatek.local/nosotros.php` | — |
| Preguntas frecuentes | `http://reciclatek.local/faq.php` | — |
| Contacto | `http://reciclatek.local/contacto.php` | — |
| Electrónica | `http://reciclatek.local/electronica.php` | — |
| Panel de administración | `http://reciclatek.local/admin.php` | `aquiles` / `1234` |
| Panel de chat admin | `http://reciclatek.local/admin_chat.php` | `debian` / `debian` |
| Monitoreo (visitas) | `http://reciclatek.local/prueba_pdo.php` | — |
| Diagrama de arquitectura | `http://reciclatek.local/diagrama.php` | — |
| Respaldo (backup) | `http://reciclatek.local/respaldo.php` | — |
| phpMyAdmin | `http://reciclatek.local:8080` | `debian` / `debian` |

---

## 2. Base de datos MySQL

| Dato | Valor |
|---|---|
| Host (interno) | `reciclatek_mysql` |
| Base de datos | `debian` |
| Usuario | `debian` |
| Contraseña | `debian` |
| Usuario root | `root` |
| Contraseña root | `debian` |

Estas credenciales están definidas en el archivo `.env`.

---

## 3. Panel de Administración del sitio (`admin.php`)

| Dato | Valor |
|---|---|
| URL | `http://reciclatek.local/admin.php` |
| Usuario | `aquiles` |
| Contraseña | `1234` |

Pestañas del panel: Mensajes de contacto · Chat · Cotizaciones · Precios (editables) · Visitas · Accesos.

> La contraseña se almacena como hash bcrypt en `admin.php`. Para cambiarla, genera un nuevo hash con:
> `php -r "echo password_hash('nueva_clave', PASSWORD_DEFAULT);"`

---

## 4. Panel de Chat del Administrador (`admin_chat.php`)

| Dato | Valor |
|---|---|
| URL | `http://reciclatek.local/admin_chat.php` |
| Usuario | `debian` |
| Contraseña | `debian` |

---

## 5. FTP (ProFTPD)

| Dato | Valor |
|---|---|
| URL / Host | `ftp://reciclatek.local` (puerto 21) |
| Usuario | `debian` |
| Contraseña | `debian` |
| Modo pasivo | puertos 30000-30009 |

---

## 6. SFTP (atmoz/sftp)

| Dato | Valor |
|---|---|
| URL / Host | `sftp://reciclatek.local` (puerto 2222) |
| Usuario | `debian` |
| Contraseña | `debian` |

---

## 7. Acceso SSH a la máquina anfitriona (Debian)

| Dato | Valor |
|---|---|
| Host | `192.168.100.34` |
| Usuario | `aq` |
| Contraseña | `12` |
| Contraseña sudo | `12` |

> Usado para administrar Docker y Git directamente en el servidor.

---

## 8. Repositorio Git (GitHub)

| Dato | Valor |
|---|---|
| URL | `https://github.com/aquilespalazuelos-png/reciclatek` |
| Rama | `main` |

> Para hacer push se requiere un Personal Access Token (PAT) de GitHub con permiso `repo`.

---

## Resumen rápido de contraseñas

| Servicio | Usuario | Contraseña |
|---|---|---|
| MySQL | `debian` (o `root`) | `debian` |
| phpMyAdmin | `debian` | `debian` |
| Panel admin (`admin.php`) | `aquiles` | `1234` |
| Panel chat admin (`admin_chat.php`) | `debian` | `debian` |
| FTP | `debian` | `debian` |
| SFTP | `debian` | `debian` |
| SSH (anfitrión) | `aq` | `12` |
