# 🔑 Credenciales del Proyecto — ReciclaTek

Documento con todas las contraseñas y accesos necesarios para operar y evaluar el proyecto.

---

## 1. Base de datos MySQL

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

## 2. phpMyAdmin

| Dato | Valor |
|---|---|
| URL | `http://reciclatek.local:8080` |
| Usuario | `debian` |
| Contraseña | `debian` |

---

## 3. Panel de Administración del sitio (`admin.php`)

| Dato | Valor |
|---|---|
| URL | `http://reciclatek.local/admin.php` |
| Usuario | `aquiles` |
| Contraseña | `1234` |

> La contraseña se almacena como hash bcrypt en `admin.php`. Para cambiarla, genera un nuevo hash con:
> `php -r "echo password_hash('nueva_clave', PASSWORD_DEFAULT);"`

---

## 4. Panel de Chat del Administrador (`admin_chat.php`)

| Dato | Valor |
|---|---|
| URL | `http://reciclatek.local/admin_chat.php` |
| Contraseña | `reciclatek2025` |

> Este panel solo pide contraseña (sin usuario).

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

## Resumen rápido

| Servicio | Usuario | Contraseña |
|---|---|---|
| MySQL | `debian` (o `root`) | `debian` |
| phpMyAdmin | `debian` | `debian` |
| Panel admin | `aquiles` | `1234` |
| Panel chat admin | *(sin usuario)* | `reciclatek2025` |
| FTP | `debian` | `debian` |
| SFTP | `debian` | `debian` |
| SSH (anfitrión) | `aq` | `12` |
