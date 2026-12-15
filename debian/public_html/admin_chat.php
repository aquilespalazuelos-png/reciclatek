<?php
// Credenciales simples para entrar al panel. Cámbialas si quieres.
$ADMIN_USER     = 'debian';
$ADMIN_PASSWORD = 'debian';
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_chat.php');
    exit;
}
if (isset($_POST['usuario'], $_POST['password'])) {
    if ($_POST['usuario'] === $ADMIN_USER && $_POST['password'] === $ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
    } else {
        $error_login = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Chat - Administrador</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #ece5dd; margin: 0; padding: 20px; display: flex; justify-content: center; }
        .chat-container { width: 100%; max-width: 700px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); overflow: hidden; display: flex; flex-direction: column; height: 80vh; }
        .header { background: #075e54; color: white; padding: 15px; font-size: 1.2rem; font-weight: bold; text-align: center; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; font-size: 0.85rem; background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 4px; }
        .session-bar { padding: 10px 15px; background: #128c7e; color: white; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; }
        .session-bar select { flex: 1; padding: 8px; border: none; border-radius: 5px; font-size: 0.9rem; }
        .messages { flex: 1; padding: 20px; overflow-y: auto; background: #e5ddd5; display: flex; flex-direction: column; }
        .msg { max-width: 70%; padding: 10px 15px; border-radius: 10px; margin-bottom: 10px; font-size: 0.95rem; }
        .msg.visitor { background: white; align-self: flex-start; border-top-left-radius: 0; }
        .msg.admin { background: #dcf8c6; align-self: flex-end; border-top-right-radius: 0; }
        .msg strong { display: block; font-size: 0.8rem; color: #555; margin-bottom: 3px; }
        .msg .hora { font-size: 0.7rem; color: #999; float: right; margin-top: 5px; margin-left: 10px; }
        .input-area { display: flex; padding: 10px; background: #f0f0f0; }
        .input-area input { flex: 1; padding: 12px; border: none; border-radius: 20px; outline: none; }
        .input-area button { background: #075e54; color: white; border: none; padding: 10px 20px; margin-left: 10px; border-radius: 20px; cursor: pointer; font-weight: bold; }
        .empty { margin: auto; color: #888; padding: 40px; text-align: center; }
        .login-box { width: 320px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .login-box h2 { margin-top: 0; color: #075e54; }
        .login-box input { width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .login-box button { width: 100%; padding: 12px; background: #075e54; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .login-box .err { color: red; margin-bottom: 10px; font-size: 0.9rem; }
    </style>
</head>
<body>

<?php if (empty($_SESSION['admin'])): ?>

    <div class="login-box">
        <h2>👑 Panel Admin</h2>
        <?php if (!empty($error_login)): ?><div class="err"><?= $error_login ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required autofocus>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
    </div>

<?php else: ?>

    <div class="chat-container">
        <div class="header">
            <span>👑 Panel de Administrador</span>
            <a href="?logout=1">Salir</a>
        </div>

        <div class="session-bar">
            <label for="session-select">Conversación:</label>
            <select id="session-select">
                <option value="">-- Cargando... --</option>
            </select>
        </div>

        <div class="messages" id="chat-messages">
            <div class="empty">Selecciona una conversación arriba</div>
        </div>

        <div class="input-area">
            <input type="text" id="chat-input" placeholder="Responde como Admin...">
            <button id="chat-send">Enviar</button>
        </div>
    </div>

    <script>
        const chatMessages = document.getElementById('chat-messages');
        const chatInput    = document.getElementById('chat-input');
        const sendBtn      = document.getElementById('chat-send');
        const sessionSel   = document.getElementById('session-select');

        let allMessages   = [];   // todos los mensajes (admin_view)
        let currentSession = '';  // sesión seleccionada en el dropdown

        function escapar(texto) {
            const div = document.createElement('div');
            div.textContent = texto == null ? '' : String(texto);
            return div.innerHTML;
        }

        // 1) Traer todos los mensajes y refrescar el dropdown de conversaciones
        function cargarTodo() {
            fetch('chat_api.php?admin_view=true')
                .then(res => res.json())
                .then(data => {
                    allMessages = data;
                    refrescarDropdown();
                    pintarMensajes();
                })
                .catch(err => console.error('Error al cargar:', err));
        }

        // 2) Construir el <select> con cada session_id y su último mensaje
        function refrescarDropdown() {
            const sesiones = {};
            allMessages.forEach(m => {
                if (!m.session_id) return;
                sesiones[m.session_id] = m; // guarda el último mensaje de cada sesión
            });

            // Ordenar por id descendente (conversación más reciente primero)
            const lista = Object.values(sesiones).sort((a, b) => b.id - a.id);

            const anterior = sessionSel.value;
            sessionSel.innerHTML = '<option value="">-- Selecciona una conversación --</option>';
            lista.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.session_id;
                const preview = (m.mensaje || '').substring(0, 30);
                opt.textContent = `${m.session_id} · ${m.usuario}: ${preview}…`;
                sessionSel.appendChild(opt);
            });

            // Restaurar selección
            if (anterior && sesiones[anterior]) {
                sessionSel.value = anterior;
            } else if (!currentSession && lista.length > 0) {
                // Auto-seleccionar la más reciente la primera vez
                sessionSel.value = lista[0].session_id;
                currentSession = lista[0].session_id;
            }
        }

        // 3) Pintar solo los mensajes de la sesión seleccionada
        function pintarMensajes() {
            if (!currentSession) {
                chatMessages.innerHTML = '<div class="empty">Selecciona una conversación arriba</div>';
                return;
            }
            const filtrados = allMessages.filter(m => m.session_id === currentSession);
            chatMessages.innerHTML = '';
            filtrados.forEach(m => {
                const clase = m.usuario === 'Admin' ? 'admin' : 'visitor';
                chatMessages.innerHTML += `
                    <div class="msg ${clase}">
                        <strong>${escapar(m.usuario)}</strong><br>
                        ${escapar(m.mensaje)}
                        <span class="hora">${escapar(m.hora)}</span>
                    </div>`;
            });
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // 4) Enviar respuesta del admin
        sendBtn.addEventListener('click', () => {
            const mensaje = chatInput.value.trim();
            if (mensaje === '') return;
            if (!currentSession) {
                alert('Primero selecciona una conversación');
                return;
            }

            const formData = new FormData();
            formData.append('usuario', 'Admin');
            formData.append('mensaje', mensaje);
            formData.append('session_id', currentSession);

            fetch('chat_api.php', { method: 'POST', body: formData })
                .then(() => {
                    chatInput.value = '';
                    cargarTodo();
                });
        });

        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendBtn.click();
        });

        // 5) Cambio de conversación en el dropdown
        sessionSel.addEventListener('change', () => {
            currentSession = sessionSel.value;
            pintarMensajes();
        });

        // 6) Cargar y refrescar cada 3 s
        cargarTodo();
        setInterval(cargarTodo, 3000);
    </script>

<?php endif; ?>

</body>
</html>