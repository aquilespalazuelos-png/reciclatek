<?php
session_start();
require 'conexion.php';

// --- Autenticación ---
$USUARIO_VALIDO = 'aquiles';
$PASS_HASH      = '$2y$10$J6vdx9yajjU88PKiGwo.YeixMlpaDPOIGCxle0Wu0QSHUUfpV3M/e';

// Si la URL dice ?logout=1, cerramos sesión inmediatamente (fuerza el login)
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'], $_POST['password'])) {
    $u = trim($_POST['usuario']);
    $p = $_POST['password'];
    if ($u === $USUARIO_VALIDO && password_verify($p, $PASS_HASH)) {
        $_SESSION['autenticado'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}

// Si no está autenticado, mostrar formulario de login
if (empty($_SESSION['autenticado'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Iniciar sesión - ReciclaTek</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background: #f4f6f8; margin: 0; display: flex; align-items: center; justify-content: center; height: 100vh; }
            .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); width: 100%; max-width: 360px; }
            .login-box h1 { margin: 0 0 5px; color: #2e7d32; font-size: 1.4rem; text-align: center; }
            .login-box p { color: #777; text-align: center; margin-bottom: 25px; font-size: 0.9rem; }
            .form-group { margin-bottom: 15px; }
            .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; font-size: 0.9rem; }
            .form-group input { width: 100%; padding: 11px; border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; box-sizing: border-box; }
            .form-group input:focus { outline: none; border-color: #2e7d32; }
            button { width: 100%; padding: 12px; background: #2e7d32; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; }
            button:hover { background: #1b5e20; }
            .error { background: #fdecea; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; text-align: center; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h1>🔒 Acceso restringido</h1>
            <p>Panel de administración ReciclaTek</p>
            <?php if ($error !== ''): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="admin.php">
                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Iniciar sesión</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Guardar cambios de precios
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['precio']) && is_array($_POST['precio'])) {
    $stmt = $pdo->prepare("UPDATE precios SET precio = ? WHERE id = ?");
    $n = 0;
    foreach ($_POST['precio'] as $id => $val) {
        $id = (int)$id;
        $val = (float)$val;
        if ($id > 0 && $val >= 0) {
            $stmt->execute([$val, $id]);
            $n++;
        }
    }
    header('Location: admin.php?tab=precios&guardado=' . $n);
    exit;
}

// Cargar datos
$contacto = $pdo->query("SELECT * FROM mensajes_contacto ORDER BY fecha DESC")->fetchAll();
$chat     = $pdo->query("SELECT id, usuario, mensaje, session_id, fecha FROM chat_mensajes ORDER BY id ASC")->fetchAll();
$visitas  = $pdo->query("SELECT * FROM log_actividad ORDER BY fecha DESC LIMIT 30")->fetchAll();
$cotizaciones = $pdo->query("SELECT * FROM cotizaciones ORDER BY fecha DESC")->fetchAll();
$precios      = $pdo->query("SELECT * FROM precios ORDER BY orden, id")->fetchAll();

// Contar conversaciones únicas
$chatSessions = [];
foreach ($chat as $c) {
    if (!empty($c['session_id'])) {
        $chatSessions[$c['session_id']] = true;
    }
}
$numSesiones = count($chatSessions);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - ReciclaTek</title>
    <style>
        :root { --primary: #2e7d32; --dark: #1a1a1a; --light: #f4f6f8; }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--light); color: #333; }
        header { background: var(--primary); color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.5rem; }
        header a { color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 5px; }
        header a:hover { background: rgba(255,255,255,0.35); }
        .wrap { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .tab { padding: 12px 24px; background: white; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .tab.active { background: var(--primary); color: white; border-color: var(--primary); }
        .panel { display: none; background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .panel.active { display: block; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { border-bottom: 1px solid #eee; padding: 10px; text-align: left; vertical-align: top; }
        th { background: #e8f5e9; color: var(--primary); }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .badge.admin { background: #dcf8c6; color: #1b5e20; }
        .badge.visitante { background: #e3f2fd; color: #0d47a1; }
        .empty { text-align: center; color: #999; padding: 40px; }
        .hora { color: #999; font-size: 0.75rem; white-space: nowrap; }
        .count { background: var(--primary); color: white; border-radius: 20px; padding: 2px 10px; font-size: 0.8rem; margin-left: 8px; }

        /* Chat interactivo */
        .chat-wrap { display: flex; height: 560px; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; background: #e5ddd5; }
        .chat-sessions { width: 290px; background: #fff; border-right: 1px solid #ddd; overflow-y: auto; flex-shrink: 0; }
        .chat-sessions h3 { margin: 0; padding: 14px 16px; background: var(--primary); color: white; font-size: 0.9rem; position: sticky; top: 0; z-index: 1; }
        .chat-session { padding: 12px 16px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.15s; }
        .chat-session:hover { background: #f5f5f5; }
        .chat-session.active { background: #e8f5e9; border-left: 4px solid var(--primary); }
        .chat-session .sid { font-weight: bold; color: var(--primary); font-size: 0.82rem; margin-bottom: 3px; }
        .chat-session .preview { color: #666; font-size: 0.78rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .chat-session .time { color: #999; font-size: 0.7rem; margin-top: 3px; }
        .chat-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .chat-messages { flex: 1; padding: 18px; overflow-y: auto; display: flex; flex-direction: column; }
        .chat-msg { max-width: 75%; padding: 8px 12px; border-radius: 8px; margin-bottom: 8px; font-size: 0.9rem; line-height: 1.4; word-wrap: break-word; }
        .chat-msg.admin { background: #dcf8c6; align-self: flex-end; border-top-right-radius: 0; }
        .chat-msg.visitante { background: #fff; align-self: flex-start; border-top-left-radius: 0; }
        .chat-msg .who { font-size: 0.72rem; color: var(--primary); font-weight: bold; margin-bottom: 3px; }
        .chat-msg .when { font-size: 0.68rem; color: #999; float: right; margin-left: 8px; }
        .chat-input-area { display: flex; padding: 10px; border-top: 1px solid #ddd; background: #fff; }
        .chat-input-area input { flex: 1; padding: 10px 16px; border: 1px solid #ccc; border-radius: 20px; outline: none; font-family: inherit; font-size: 0.95rem; }
        .chat-input-area input:focus { border-color: var(--primary); }
        .chat-input-area button { margin-left: 8px; padding: 10px 22px; background: var(--primary); color: white; border: none; border-radius: 20px; cursor: pointer; font-weight: bold; }
        .chat-input-area button:hover { background: #1b5e20; }
        .chat-main .empty { margin: auto; }
    </style>
</head>
<body>
    <header>
        <h1>👑 Panel de Administración - ReciclaTek</h1>
        <div>
            <a href="index.php">← Volver al sitio</a>
            <a href="admin.php?logout=1" style="background: rgba(0,0,0,0.2); margin-left: 8px;">Cerrar sesión</a>
        </div>
    </header>

    <div class="wrap">
        <div class="tabs">
            <div class="tab active" data-tab="contacto">📩 Mensajes de contacto <span class="count"><?php echo count($contacto); ?></span></div>
            <div class="tab" data-tab="chat">💬 Chat <span class="count" id="chat-count"><?php echo $numSesiones; ?></span></div>
            <div class="tab" data-tab="cotizaciones">🧾 Cotizaciones <span class="count"><?php echo count($cotizaciones); ?></span></div>
            <div class="tab" data-tab="precios">💰 Precios <span class="count"><?php echo count($precios); ?></span></div>
            <div class="tab" data-tab="visitas">📊 Visitas (log)</div>
            <div class="tab" data-tab="accesos">🔗 Accesos</div>
        </div>

        <!-- CONTACTO -->
        <div class="panel active" id="tab-contacto">
            <h2>Mensajes del formulario de contacto</h2>
            <?php if (count($contacto) === 0): ?>
                <div class="empty">No hay mensajes de contacto todavía.</div>
            <?php else: ?>
            <table>
                <thead><tr><th>Fecha</th><th>Nombre</th><th>Email</th><th>Mensaje</th></tr></thead>
                <tbody>
                <?php foreach ($contacto as $m): ?>
                    <tr>
                        <td class="hora"><?php echo e($m['fecha']); ?></td>
                        <td><strong><?php echo e($m['nombre']); ?></strong></td>
                        <td><?php echo e($m['email']); ?></td>
                        <td><?php echo e($m['mensaje']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- CHAT -->
        <div class="panel" id="tab-chat">
            <h2>Chat con visitantes</h2>
            <div class="chat-wrap">
                <aside class="chat-sessions" id="chat-sessions">
                    <h3>Conversaciones</h3>
                </aside>
                <div class="chat-main">
                    <div class="chat-messages" id="chat-messages">
                        <div class="empty">Selecciona una conversación</div>
                    </div>
                    <div class="chat-input-area">
                        <input type="text" id="chat-input" placeholder="Responde como Admin..." autocomplete="off">
                        <button id="chat-send">Enviar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- VISITAS -->
        <div class="panel" id="tab-visitas">
            <h2>Últimas 30 visitas registradas</h2>
            <?php if (count($visitas) === 0): ?>
                <div class="empty">No hay visitas registradas todavía.</div>
            <?php else: ?>
            <table>
                <thead><tr><th>Fecha</th><th>IP</th><th>Método</th><th>URL</th><th>Navegador</th></tr></thead>
                <tbody>
                <?php foreach ($visitas as $v): ?>
                    <tr>
                        <td class="hora"><?php echo e($v['fecha']); ?></td>
                        <td><?php echo e($v['ip']); ?></td>
                        <td><?php echo e($v['metodo']); ?></td>
                        <td><?php echo e($v['url']); ?></td>
                        <td><?php echo e($v['navegador']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- COTIZACIONES -->
        <div class="panel" id="tab-cotizaciones">
            <h2>Cotizaciones guardadas</h2>
            <?php if (count($cotizaciones) === 0): ?>
                <div class="empty">No hay cotizaciones guardadas todavía.</div>
            <?php else: ?>
            <table>
                <thead><tr><th>#</th><th>Fecha</th><th>IP</th><th>Materiales</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($cotizaciones as $cz):
                    $items = json_decode($cz['items'], true);
                ?>
                    <tr>
                        <td><?php echo (int)$cz['id']; ?></td>
                        <td class="hora"><?php echo e($cz['fecha']); ?></td>
                        <td><?php echo e($cz['ip']); ?></td>
                        <td>
                            <?php if (is_array($items)): ?>
                                <?php foreach ($items as $it): ?>
                                    <div>
                                        <strong><?php echo e($it['material'] ?? ''); ?></strong>:
                                        <?php echo e($it['cantidad'] ?? 0); ?> <?php echo e($it['unidad'] ?? ''); ?>
                                        × $<?php echo e($it['precio'] ?? 0); ?> = $<?php echo number_format((float)($it['subtotal'] ?? 0), 2); ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <?php echo e($cz['items']); ?>
                            <?php endif; ?>
                        </td>
                        <td><strong>$<?php echo number_format((float)$cz['total'], 2); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- PRECIOS -->
        <div class="panel" id="tab-precios">
            <h2>Precios de los productos</h2>
            <?php if (isset($_GET['guardado'])): ?>
                <div style="background:#e8f5e9;border-left:4px solid #2e7d32;padding:12px 16px;border-radius:6px;margin-bottom:16px;color:#1b5e20;">
                    ✅ Precios actualizados (<?php echo (int)$_GET['guardado']; ?> productos). Los cambios ya se guardaron en la base de datos.
                </div>
            <?php endif; ?>
            <form method="POST" action="admin.php">
                <table>
                    <thead><tr><th>#</th><th>Material</th><th>Categoría</th><th>Unidad</th><th>Precio (MXN)</th></tr></thead>
                    <tbody>
                    <?php foreach ($precios as $p): ?>
                        <tr>
                            <td><?php echo (int)$p['id']; ?></td>
                            <td><strong><?php echo e($p['material']); ?></strong></td>
                            <td class="hora"><?php echo e($p['categoria']); ?></td>
                            <td><?php echo e($p['unidad']); ?></td>
                            <td>
                                <input type="number" name="precio[<?php echo (int)$p['id']; ?>]" value="<?php echo e($p['precio']); ?>" min="0" step="0.01" style="width:110px;padding:8px;border:1px solid #ccc;border-radius:6px;font-size:0.95rem;">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="margin-top:16px;">
                    <button type="submit" style="background:#2e7d32;color:#fff;border:none;padding:12px 26px;border-radius:6px;font-size:1rem;font-weight:600;cursor:pointer;">Guardar cambios de precios</button>
                </div>
            </form>
        </div>

        <!-- ACCESOS -->
        <div class="panel" id="tab-accesos">
            <h2>Accesos rápidos</h2>
            <p style="color:#666;margin-bottom:20px;">Enlaces a las herramientas del proyecto. Se abren en una pestaña nueva.</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px;">
                <a href="admin_chat.php" target="_blank" style="display:block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:18px;text-decoration:none;color:#333;">
                    <div style="font-size:1.5rem;margin-bottom:6px;">💬</div>
                    <div style="font-weight:700;color:#2e7d32;">Panel de chat admin</div>
                    <div style="font-size:0.8rem;color:#888;">admin_chat.php · debian / debian</div>
                </a>
                <a href="prueba_pdo.php" target="_blank" style="display:block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:18px;text-decoration:none;color:#333;">
                    <div style="font-size:1.5rem;margin-bottom:6px;">📊</div>
                    <div style="font-weight:700;color:#2e7d32;">Monitoreo (visitas)</div>
                    <div style="font-size:0.8rem;color:#888;">prueba_pdo.php</div>
                </a>
                <a href="diagrama.php" target="_blank" style="display:block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:18px;text-decoration:none;color:#333;">
                    <div style="font-size:1.5rem;margin-bottom:6px;">🗺️</div>
                    <div style="font-weight:700;color:#2e7d32;">Diagrama de arquitectura</div>
                    <div style="font-size:0.8rem;color:#888;">diagrama.php</div>
                </a>
                <a href="respaldo.php" target="_blank" style="display:block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:18px;text-decoration:none;color:#333;">
                    <div style="font-size:1.5rem;margin-bottom:6px;">💾</div>
                    <div style="font-weight:700;color:#2e7d32;">Respaldo (backup)</div>
                    <div style="font-size:0.8rem;color:#888;">respaldo.php</div>
                </a>
                <a href="http://reciclatek.local:8080" target="_blank" style="display:block;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:18px;text-decoration:none;color:#333;">
                    <div style="font-size:1.5rem;margin-bottom:6px;">🗄️</div>
                    <div style="font-weight:700;color:#2e7d32;">phpMyAdmin</div>
                    <div style="font-size:0.8rem;color:#888;">puerto 8080 · debian / debian</div>
                </a>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
                tab.classList.add('active');
                document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
                if (tab.dataset.tab === 'chat') cargarChat();
            });
        });

        let allChat = [];
        let currentSession = '';

        function chatEsc(t) {
            const d = document.createElement('div');
            d.textContent = t == null ? '' : String(t);
            return d.innerHTML;
        }

        function cargarChat() {
            fetch('chat_api.php?admin_view=true')
                .then(r => r.json())
                .then(data => {
                    if (!Array.isArray(data)) {
                        console.error('Error del servidor:', data);
                        return;
                    }
                    allChat = data;
                    refrescarSesiones();
                    pintarChat();
                    document.getElementById('chat-count').textContent = Object.keys(
                        data.reduce((acc, m) => (m.session_id ? (acc[m.session_id] = 1, acc) : acc), {})
                    ).length;
                })
                .catch(err => console.error('Error chat:', err));
        }

        function refrescarSesiones() {
            const cont = document.getElementById('chat-sessions');
            const sesiones = {};
            allChat.forEach(m => { if (m.session_id) sesiones[m.session_id] = m; });
            const lista = Object.values(sesiones).sort((a, b) => b.id - a.id);

            if (!currentSession && lista.length > 0) currentSession = lista[0].session_id;

            let html = '<h3>Conversaciones (' + lista.length + ')</h3>';
            if (lista.length === 0) {
                html += '<div style="padding:20px;text-align:center;color:#999;font-size:0.85rem;">Sin mensajes</div>';
            } else {
                lista.forEach(m => {
                    const active = m.session_id === currentSession ? 'active' : '';
                    const preview = (m.mensaje || '').substring(0, 40);
                    html += `<div class="chat-session ${active}" data-sid="${chatEsc(m.session_id)}">
                        <div class="sid">👤 ${chatEsc(m.session_id)}</div>
                        <div class="preview">${chatEsc(m.usuario)}: ${chatEsc(preview)}</div>
                        <div class="time">${chatEsc(m.fecha)}</div>
                    </div>`;
                });
            }
            cont.innerHTML = html;

            cont.querySelectorAll('.chat-session').forEach(el => {
                el.addEventListener('click', () => {
                    currentSession = el.dataset.sid;
                    refrescarSesiones();
                    pintarChat();
                });
            });
        }

        function pintarChat() {
            const cont = document.getElementById('chat-messages');
            if (!currentSession) {
                cont.innerHTML = '<div class="empty">Selecciona una conversación</div>';
                return;
            }
            const msgs = allChat.filter(m => m.session_id === currentSession);
            if (msgs.length === 0) {
                cont.innerHTML = '<div class="empty">Sin mensajes</div>';
                return;
            }
            let html = '';
            msgs.forEach(m => {
                const cls = m.usuario === 'Admin' ? 'admin' : 'visitante';
                html += `<div class="chat-msg ${cls}">
                    <div class="who">${chatEsc(m.usuario)} <span class="when">${chatEsc(m.fecha)}</span></div>
                    ${chatEsc(m.mensaje)}
                </div>`;
            });
            cont.innerHTML = html;
            cont.scrollTop = cont.scrollHeight;
        }

        document.getElementById('chat-send').addEventListener('click', () => {
            const inp = document.getElementById('chat-input');
            const msg = inp.value.trim();
            if (!msg) return;
            if (!currentSession) { alert('Selecciona una conversación primero'); return; }

            const fd = new FormData();
            fd.append('usuario', 'Admin');
            fd.append('mensaje', msg);
            fd.append('session_id', currentSession);

            fetch('chat_api.php', { method: 'POST', body: fd })
                .then(() => { inp.value = ''; cargarChat(); });
        });

        document.getElementById('chat-input').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') document.getElementById('chat-send').click();
        });

        cargarChat();
        setInterval(() => {
            if (document.getElementById('tab-chat').classList.contains('active')) cargarChat();
        }, 3000);

        // Abrir pestaña según la URL (?tab=precios, ?tab=cotizaciones, etc.)
        (function () {
            const tabParam = new URLSearchParams(location.search).get('tab');
            if (!tabParam) return;
            const t = document.querySelector('.tab[data-tab="' + tabParam + '"]');
            if (t) t.click();
        })();
    </script>
</body>
</html>