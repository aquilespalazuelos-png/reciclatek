# Diagrama de flujo de la aplicación ReciclaTek

Cómo fluye una petición desde el navegador y cómo interactúan los distintos servicios del proyecto.

```mermaid
flowchart TB
    subgraph FlujoWeb["Flujo de una petición web"]
        A["1. Usuario escribe<br/>reciclatek.local"] --> B["2. Apache recibe la petición<br/>(puerto 80/443)"]
        B --> C["3. PHP ejecuta index.php<br/>u otra página"]
        C --> D["4. conexion.php<br/>se conecta a MySQL (PDO)"]
        D --> E[("5. MySQL devuelve datos<br/>(tablas: log_actividad,<br/>chat_mensajes, mensajes_contacto)")]
        E --> F["6. PHP genera el HTML"]
        F --> G["7. Apache responde al navegador"]
    end

    subgraph FlujoContacto["Flujo del formulario de contacto"]
        C1["Usuario llena el formulario"] --> C2["POST a procesar_mensaje.php"]
        C2 --> C3["Valida campos"]
        C3 --> C4["INSERT en mensajes_contacto"]
        C4 --> C5["Redirige a contacto.php?mensaje=exito"]
    end

    subgraph FlujoChat["Flujo del chat en vivo"]
        H1["Usuario escribe en el widget"] --> H2["POST a chat_api.php"]
        H2 --> H3["INSERT en chat_mensajes"]
        H3 --> H4["Admin responde en admin_chat.php"]
        H4 --> H5["INSERT (usuario=Admin)"]
        H5 --> H6["Cliente recarga cada 3s<br/>(polling con fetch)"]
    end

    subgraph FlujoFTP["Flujo de transferencia de archivos"]
        F1["Cliente FTP/SFTP"] --> F2["Se conecta (puerto 21 / 2222)"]
        F2 --> F3["Escribe en ./debian/public_html"]
        F3 --> F4["Apache sirve el archivo<br/>al instante (mismo volumen)"]
    end
```