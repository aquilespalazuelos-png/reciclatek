<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagrama de Arquitectura</title>
    <script type="module">
        import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.esm.min.mjs';
        mermaid.initialize({
            startOnLoad: true,
            theme: 'default',
            flowchart: {
                useMaxWidth: false,   // 👈 desactiva el ajuste automático
                htmlLabels: true,
                curve: 'basis'
            }
        });
    </script>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
            display: flex;
            justify-content: center;
        }
        .contenedor {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow-x: auto;          /* scroll horizontal si se pasa */
            width: 100%;
            max-width: 1600px;         /* 👈 ancho máximo del lienzo */
        }
        .mermaid svg {
            width: 1400px !important;  /* 👈 fuerza el ancho del SVG */
            height: auto !important;
            max-width: none !important;
        }
        .mermaid {
            font-size: 18px;           /* 👈 agranda el texto de los nodos */
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <pre class="mermaid">
            flowchart TB
                subgraph Usuario["🌐 Cliente / Navegador"]
                    NAV["Navegador Web"]
                    CLI["Cliente FTP/SFTP"]
                end

                subgraph RedDocker["🔗 Red Docker: reciclatek_network (bridge)"]
                    PHP["reciclatek_php<br/>Apache + PHP 8.2<br/>puertos 80 / 443"]
                    PMA["reciclatek_phpmyadmin<br/>phpMyAdmin<br/>puerto 8080"]
                    FTP["reciclatek_proftpd<br/>ProFTPD<br/>puerto 21 + 30000-30009"]
                    SFTP["reciclatek_sftp<br/>atmoz/sftp<br/>puerto 2222"]
                    DB[("reciclatek_mysql<br/>MySQL 8.4<br/>puerto 3306 (interno)")]
                end

                subgraph Volumenes["💾 Volúmenes persistentes"]
                    WEB["Volumen web<br/>./debian/public_html<br/>→ /var/www/html"]
                    MYSQL["Volumen BD<br/>./mysql-data<br/>→ /var/lib/mysql"]
                    KEYS["Volumen llaves<br/>./ssh-keys"]
                end

                NAV -->|"HTTP:80 / HTTPS:443"| PHP
                NAV -->|"HTTP:8080"| PMA
                CLI -->|"FTP:21"| FTP
                CLI -->|"SFTP:2222"| SFTP

                PHP -->|"PDO / mysqli (3306)"| DB
                PMA -->|"PMA_HOST (3306)"| DB

                PHP -->|"lee archivos"| WEB
                FTP -->|"escribe archivos"| WEB
                SFTP -->|"escribe archivos"| WEB
                DB -->|"datos"| MYSQL
                SFTP -->|"llaves host"| KEYS
        </pre>
    </div>
</body>
</html>