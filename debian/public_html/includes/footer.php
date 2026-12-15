    <footer>
        <div class="footer-grid">
            <div>
                <h4>ReciclaTek</h4>
                <p>Reciclaje Tecnológico responsable.</p>
                <p>Recuperamos y transformamos desechos electrónicos para darles una segunda vida.</p>
            </div>
            <div>
                <h4>Enlaces</h4>
                <a href="index.php">Inicio</a>
                <a href="precios.php">Precios</a>
                <a href="cotizador.php">Cotizador</a>
                <a href="nosotros.php">Nosotros</a>
                <a href="faq.php">Preguntas frecuentes</a>
            </div>
            <div>
                <h4>Contacto</h4>
                <p>📞 6677129389 · 6677153300</p>
                <p>✉️ info@reciclatek.com</p>
                <p>📍 Ruperto L. Paliza 1195 Sur, Colonia Guadalupe, Culiacán, Sinaloa</p>
            </div>
        </div>
        <div class="footer-bottom">
            © 2025 ReciclaTek. Todos los derechos reservados.
        </div>
    </footer>

    <?php 
    // Detectamos el nombre de la página actual para saber si estamos en el admin
    $pagina_actual = basename($_SERVER['PHP_SELF']); 
    
    // REGLA 1: Si NO estamos en admin.php, mostramos el globo de mensaje rápido
    if ($pagina_actual !== 'admin.php'): 
    ?>
        <!-- GLOBO FLOTANTE DE MENSAJE RÁPIDO -->
        <div id="chat-widget" style="position: fixed; bottom: 20px; right: 20px; width: 320px; font-family: sans-serif; z-index: 1000;">
            <button id="chat-toggle" style="width: 100%; background: #2e7d32; color: white; border: none; padding: 15px; border-radius: 10px 10px 0 0; font-size: 1.1rem; font-weight: bold; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                💬 Mensaje rápido
            </button>
            
            <div id="chat-box" style="display: none; background: white; border: 1px solid #ccc; border-radius: 0 0 10px 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                <div id="chat-messages" style="height: 250px; overflow-y: auto; padding: 10px; background: #f9f9f9; font-size: 0.9rem;"></div>
                <div style="display: flex; border-top: 1px solid #ddd;">
                    <input type="text" id="chat-input" placeholder="Escribe un mensaje..." style="flex: 1; padding: 10px; border: none; outline: none;">
                    <button id="chat-send" style="background: #2e7d32; color: white; border: none; padding: 10px 15px; cursor: pointer;">➤</button>
                </div>
            </div>
        </div>

        <script>
            let sessionId = localStorage.getItem('reciclatek_chat_sid');
            if (!sessionId) {
                sessionId = 'sess_' + Math.random().toString(36).substr(2, 9);
                localStorage.setItem('reciclatek_chat_sid', sessionId);
            }

            const toggleBtn    = document.getElementById('chat-toggle');
            const chatBox      = document.getElementById('chat-box');
            const chatMessages = document.getElementById('chat-messages');
            const chatInput    = document.getElementById('chat-input');
            const sendBtn      = document.getElementById('chat-send');

            toggleBtn.addEventListener('click', () => {
                chatBox.style.display = chatBox.style.display === 'none' ? 'block' : 'none';
                if (chatBox.style.display === 'block') cargarMensajes();
            });

            function escapar(texto) {
                const div = document.createElement('div');
                div.textContent = texto == null ? '' : String(texto);
                return div.innerHTML;
            }

            function cargarMensajes() {
                fetch(`chat_api.php?session_id=${encodeURIComponent(sessionId)}`)
                    .then(res => res.json())
                    .then(data => {
                        chatMessages.innerHTML = '';
                        if (!Array.isArray(data)) {
                            chatMessages.innerHTML = `<div style="color:red; font-size:12px;">Error BD: ${data.error || 'Desconocido'}</div>`;
                            return;
                        }
                        if (data.length === 0) {
                            chatMessages.innerHTML = '<div style="color:#999; font-size:12px; text-align:center;">Aún no hay mensajes</div>';
                            return;
                        }
                        
                        data.forEach(msg => {
                            const esAdmin = msg.usuario === 'Admin';
                            const estiloFondo = esAdmin ? '#dcf8c6' : '#ffffff';
                            const alineacion  = esAdmin ? 'text-align: right;' : 'text-align: left;';
                            chatMessages.innerHTML += `
                                <div style="margin-bottom: 8px; background: ${estiloFondo}; padding: 8px; border-radius: 5px; ${alineacion}">
                                    <strong style="color: #2e7d32; font-size: 0.8rem;">${escapar(msg.usuario)}</strong><br>
                                    ${escapar(msg.mensaje)}
                                    <span style="font-size: 0.7rem; color: #999;">(${escapar(msg.fecha)})</span>
                                </div>`;
                        });
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    })
                    .catch(err => {
                        chatMessages.innerHTML = `<div style="color:red; font-size:12px;">Error de red</div>`;
                    });
            }

            sendBtn.addEventListener('click', () => {
                const mensaje = chatInput.value.trim();
                if (mensaje === '') return;

                const formData = new FormData();
                formData.append('usuario', 'Visitante');
                formData.append('mensaje', mensaje);
                formData.append('session_id', sessionId);

                sendBtn.disabled = true;
                fetch('chat_api.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if (data.ok === false) {
                            alert('Error al enviar: ' + data.error);
                        } else {
                            chatInput.value = '';
                            cargarMensajes();
                        }
                    })
                    .catch(err => alert('Error de red al enviar'))
                    .finally(() => { sendBtn.disabled = false; });
            });

            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendBtn.click();
            });

            setInterval(() => {
                if (chatBox.style.display === 'block') cargarMensajes();
            }, 3000);
        </script>
    <?php endif; ?>

    <!-- LIGHTBOX (zoom de imágenes) -->
    <div id="lightbox" class="lb-overlay" aria-hidden="true">
        <div class="lb-box">
            <button type="button" class="lb-close" aria-label="Cerrar">&times;</button>
            <img class="lb-img" src="" alt="">
            <div class="lb-cap"><b></b><span></span></div>
        </div>
    </div>
    <script>
        (function () {
            const lb = document.getElementById('lightbox');
            if (!lb) return;
            const lbImg = lb.querySelector('.lb-img');
            const capB = lb.querySelector('.lb-cap b');
            const capS = lb.querySelector('.lb-cap span');

            function abrir(src, titulo, sub) {
                if (!src) return;
                lbImg.src = src;
                lbImg.alt = titulo || '';
                capB.textContent = titulo || '';
                capS.textContent = sub || '';
                lb.classList.add('open');
                lb.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function cerrar() {
                lb.classList.remove('open');
                lb.setAttribute('aria-hidden', 'true');
                lbImg.src = '';
                document.body.style.overflow = '';
            }

            document.addEventListener('click', function (e) {
                const t = e.target.closest('[data-full]');
                if (t) {
                    e.preventDefault();
                    abrir(t.getAttribute('data-full'), t.getAttribute('data-title') || t.getAttribute('alt') || '', t.getAttribute('data-sub') || '');
                    return;
                }
                if (e.target === lb) cerrar();
            });
            lb.querySelector('.lb-close').addEventListener('click', cerrar);
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') cerrar(); });
        })();
    </script>

</body>
</html>