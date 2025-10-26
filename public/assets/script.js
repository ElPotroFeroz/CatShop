let cartCount = 0;
        const cartCountElement = document.getElementById('cartCount');

        function addToCart(productName, price) {
            cartCount++;
            cartCountElement.textContent = cartCount;
            
            // Animación del botón
            const buttons = document.querySelectorAll('.product-btn');
            buttons.forEach(btn => {
                if (btn.textContent === 'Añadir al Carrito') {
                    btn.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        btn.style.transform = 'scale(1)';
                    }, 150);
                }
            });

            // Mostrar mensaje de confirmación
            showNotification(`${productName} añadido al carrito - €${price}`);
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                z-index: 1000;
                animation: slideIn 0.3s ease;
            `;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Smooth scrolling para los enlaces
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Añadir estilos de animación adicionales
        const additionalStyles = document.createElement('style');
        additionalStyles.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(additionalStyles);

    //Desplegable de Categorias
    const btnCategorias = document.getElementById("btnCategorias");
    const menuCategorias = document.getElementById("menuCategorias");

    btnCategorias.addEventListener("click", (e) => {
        e.preventDefault();
        menuCategorias.classList.toggle("show");
    });

    document.addEventListener("click", (e) => {
        if (!btnCategorias.contains(e.target) && !menuCategorias.contains(e.target)) {
        menuCategorias.classList.remove("show");
        }
    });