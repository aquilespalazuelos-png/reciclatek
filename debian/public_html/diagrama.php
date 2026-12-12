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
            flowchart TD
                User(["Cliente / Navegador"]) -->|HTTP:80/443| PHP["reciclatek_php<br>Apache + PHP"]
                User -->|HTTP:8080| PMA["reciclatek_phpmyadmin<br>phpMyAdmin"]
                User -->|FTP:21| FTP["reciclatek_proftpd<br>ProFTPD"]
                User -->|SFTP:2222| SFTP["reciclatek_sftp<br>atmoz/sftp"]

                subgraph RedDocker ["Red Docker: reciclatek_network (Bridge)"]
                    PHP -- "PDO / mysqli" --> DB[("reciclatek_mysql<br>MySQL 8.4")]
                    PMA -- "PMA_HOST" --> DB
                    
                    FTP -- "Escribe archivos" --> Vol["Volumen compartido<br>./debian/public_html"]
                    SFTP -- "Escribe archivos" --> Vol
                    PHP -- "Lee archivos" --> Vol
                end
        </pre>
    </div>
</body>
</html>