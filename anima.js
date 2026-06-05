document.addEventListener('DOMContentLoaded', () => {
    const carContainer = document.querySelector('.cars');
    const notification = document.getElementById('notification');
    const btnNavRegistro = document.getElementById('btn-nav-registro');
    const btnNavLogin = document.getElementById('btn-nav-login');
    const formRegistro = document.getElementById('form-registro');
    const formLogin = document.getElementById('form-login');

    // === CONTROL DEL MENÚ DE HAMBURGUESA ===
    const menuToggle = document.getElementById('menu-toggle');
    const mainNav = document.getElementById('main-nav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation(); 
            menuToggle.classList.toggle('active');
            mainNav.classList.toggle('open');
        });

        // Cerrar menú al hacer clic en un enlace interno
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                mainNav.classList.remove('open');
            });
        });

        // Cerrar menú al hacer clic en cualquier otra parte de la pantalla
        document.addEventListener('click', (e) => {
            if (!mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
                menuToggle.classList.remove('active');
                mainNav.classList.remove('open');
            }
        });
    }

    // === CONTROL DE MODALES ===
    window.abrirModal = (id) => {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('show-modal');
    };
    
    window.cerrarModal = (id) => {
        const modal = document.getElementById(id);
        if (modal) modal.classList.remove('show-modal');
    };

    // Cerrar modales mediante las cruces (X)
    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', () => {
            const modalId = button.getAttribute('data-close');
            cerrarModal(modalId);
        });
    });

    // Cerrar modales haciendo clic en el fondo exterior gris
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('show-modal');
        }
    });

    if (btnNavRegistro) {
        btnNavRegistro.addEventListener('click', (e) => { 
            e.preventDefault(); 
            abrirModal('modal-registro'); 
        });
    }

    if (btnNavLogin) {
        btnNavLogin.addEventListener('click', (e) => {
            e.preventDefault();
            const isLogged = btnNavLogin.getAttribute('data-logged') === 'true';

            if (isLogged) {
                if (confirm("¿Deseas cerrar tu sesión premium?")) {
                    fetch('auth.php?action=logout')
                        .then(res => res.json())
                        .then(data => { if(data.success) window.location.reload(); });
                }
            } else {
                abrirModal('modal-login');
            }
        });
    }

    // === ENVÍO DE FORMULARIOS MEDIANTE FETCH ===
    if (formRegistro) {
        formRegistro.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('auth.php?action=registrar', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        cerrarModal('modal-registro');
                        e.target.reset();
                        abrirModal('modal-login');
                    }
                });
        });
    }

    if (formLogin) {
        formLogin.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            fetch('auth.php?action=login', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload(); 
                    } else {
                        alert(data.message);
                    }
                });
        });
    }

    // === COMPRAS ===
    if (carContainer) {
        carContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-buy')) {
                const isLogged = btnNavLogin ? btnNavLogin.getAttribute('data-logged') === 'true' : false;
                
                if (!isLogged) {
                    alert("🔒 Acceso Exclusivo. Por favor inicia sesión.");
                    abrirModal('modal-login');
                    return;
                }

                const carCard = e.target.closest('.car');
                const carName = carCard.querySelector('h3').textContent.trim();
                ejecutarCompra(carName, carCard);
            }
        });
    }

    function ejecutarCompra(nombre, elemento) {
        const formData = new FormData();
        formData.append('auto', nombre);

        fetch('auth.php?action=comprar', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (notification) {
                        notification.textContent = `🎉 ¡Felicidades ${data.nombre_usuario}! Adquiriste el ${nombre}`;
                        notification.classList.remove('hidden');
                        notification.classList.add('show');
                        elemento.classList.add('purchased');

                        setTimeout(() => {
                            notification.classList.remove('show');
                            notification.classList.add('hidden');
                        }, 3500);
                    }
                } else {
                    alert(data.message);
                }
            });
    }
});
