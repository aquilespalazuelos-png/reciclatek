# Planeación y Objetivos del Proyecto — ReciclaTek

## 1. Objetivo general

Diseñar, implementar y desplegar una solución integral basada en contenedores Docker que atienda una necesidad real de una organización dedicada al reciclaje de material electrónico, aplicando los conceptos de virtualización ligera, Docker Compose, redes, volúmenes persistentes, seguridad y control de versiones.

## 2. Objetivos específicos

1. Diseñar una arquitectura de microservicios con contenedores para web, base de datos y transferencia de archivos.
2. Implementar un sitio web en PHP con Apache que presente los servicios y materiales de la organización.
3. Integrar una base de datos MySQL con persistencia de datos mediante volúmenes.
4. Configurar servicios de transferencia de archivos (FTP y SFTP).
5. Orquestar todos los servicios con Docker Compose.
6. Implementar medidas básicas de seguridad (autenticación, consultas preparadas, variables de entorno).
7. Versionar el código mediante un repositorio Git.
8. Documentar el proceso y generar evidencias del proyecto.

## 3. Alcance

### Incluye
- 5 contenedores: PHP/Apache, MySQL, phpMyAdmin, ProFTPD y SFTP.
- Red bridge interna `reciclatek_network`.
- Volúmenes persistentes para el código web y la base de datos.
- Sitio web con inicio (carrusel de fotos), página de precios (150 materiales con foto y precio), cotizador, nosotros con mapa, FAQ y contacto.
- Panel de administración protegido con pestañas: mensajes de contacto, chat, cotizaciones, precios (editables), visitas y accesos.
- Chat en vivo y formulario de contacto.
- Base de datos con 5 tablas: `log_actividad`, `chat_mensajes`, `mensajes_contacto`, `precios` y `cotizaciones`.
- Respaldo de base de datos y sitio.
- Documentación y evidencias (README, credenciales, reporte técnico, diagramas, estructura).

### No incluye
- Certificados SSL emitidos por autoridades de confianza (se usa autofirmado).
- Integración con pasarelas de pago.
- Aplicación móvil.
- Blog y sistema de usuarios/cuentas de clientes (descartados del alcance).

## 4. Roles del equipo

| Rol | Responsabilidad |
|---|---|
| Líder de proyecto | Coordinación, planeación y seguimiento |
| Desarrollador backend | PHP, MySQL, lógica del sitio |
| Desarrollador frontend | HTML, CSS, interfaz de usuario |
| DevOps / Docker | Dockerfiles, Compose, redes, volúmenes |
| Seguridad y QA | Pruebas, medidas de seguridad, documentación |

## 5. Cronograma (fases)

| Fase | Actividad | Estado |
|---|---|---|
| 1 | Planeación y definición de objetivos | ✅ Completado |
| 2 | Diseño de arquitectura | ✅ Completado |
| 3 | Implementación de contenedores | ✅ Completado |
| 4 | Configuración de Compose, redes y volúmenes | ✅ Completado |
| 5 | Desarrollo del sitio web (PHP/MySQL) | ✅ Completado |
| 6 | Medidas de seguridad | ✅ Completado |
| 7 | Pruebas funcionales y de conectividad | ✅ Completado |
| 8 | Documentación y evidencias | ✅ Completado |
| 9 | Rediseño del sitio estilo E-Mex (precios, cotizador, imágenes, panel admin) | ✅ Completado |

## 6. Recursos

- **Hardware**: máquina anfitriona Debian Linux con Docker.
- **Software**: Docker Engine, Docker Compose, PHP 8.2, Apache, MySQL 8.4, Git.
- **Red**: red local con acceso a los puertos 80, 443, 8080, 21 y 2222.
- **Repositorio Git**: https://github.com/aquilespalazuelos-png/reciclatek
