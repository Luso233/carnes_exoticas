<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jungle Meat - Carnes Exóticas Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --safari-green: #2d5016;
            --safari-brown: #8b4513;
            --safari-tan: #d2b48c;
            --safari-cream: #f5f5dc;
            --safari-gold: #daa520;
        }
        
        body {
            background-color: var(--safari-cream);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--safari-green) 0%, var(--safari-brown) 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .hero-section {
            background: linear-gradient(rgba(45, 80, 22, 0.8), rgba(139, 69, 19, 0.8)), 
                        url('Imagenes/Sabana.jpg') center/cover;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .section-title {
            color: var(--safari-green);
            border-bottom: 3px solid var(--safari-gold);
            padding-bottom: 10px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        
        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: white;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--safari-gold);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .product-price {
            color: var(--safari-brown);
            font-weight: bold;
            font-size: 1.3rem;
        }
        
        .btn-safari {
            background: linear-gradient(135deg, var(--safari-green), var(--safari-brown));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-safari:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
        
        .cart-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
        }
        
        .quantity-badge {
            background: var(--safari-gold);
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        
        .animal-icon {
            font-size: 1.5rem;
            margin-right: 10px;
            color: var(--safari-brown);
        }
        
        .feature-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin: 10px 0;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 80px 0;
            }
            
            .product-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-paw me-2"></i>
                <strong>Jungle Meat</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#productos"><i class="fas fa-utensils me-1"></i> Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#carrito"><i class="fas fa-shopping-cart me-1"></i> Carrito <span id="cart-badge" class="quantity-badge">0</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="#registro"><i class="fas fa-user me-1"></i> Registro</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Jungle Meat</h1>
            <p class="lead mb-4">Descubre los sabores más salvajes y exóticos de la naturaleza</p>
            <a href="#productos" class="btn btn-safari btn-lg">
                <i class="fas fa-binoculars me-2"></i>Explorar Carnes Exóticas
            </a>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                        <h5>100% Natural</h5>
                        <p class="text-muted">Carnes de crianza sostenible y controlada</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-shipping-fast fa-3x text-warning mb-3"></i>
                        <h5>Envío Rápido</h5>
                        <p class="text-muted">Entrega en frío a domicilio en 24h</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-award fa-3x text-danger mb-3"></i>
                        <h5>Calidad Premium</h5>
                        <p class="text-muted">Certificaciones de calidad internacional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos desde Base de Datos -->
    <section id="productos" class="py-5">
        <div class="container">
            <h2 class="section-title">Nuestras Carnes Exóticas</h2>
            <p class="text-center text-muted mb-5">Selecciona los kilos de cada carne exótica que deseas ordenar</p>
            <div class="row">
                <?php
                include 'config.php';
                
                // Mapeo de imágenes para cada producto
                $product_images = [
                    'Canguro' => 'Imagenes/Canguro.jpg',
                    'Avestruz' => 'Imagenes/Avestruz.jpg',
                    'Búfalo' => 'Imagenes/Bufalo.jpg',
                    'Jabalí' => 'Imagenes/Jabali.jpg',
                    'Cocodrilo' => 'Imagenes/Cocodrilo.jpg',
                    'Venado' => 'Imagenes/Venado.jpg',
                    'Ñandú' => 'Imagenes/Chingadera.jpg'
                ];
                
                $sql = "SELECT p.*, c.nombre as categoria_nombre 
                        FROM producto p 
                        JOIN categoria c ON p.id_categoria = c.id_categoria";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $image_url = 'https://images.unsplash.com/photo-1551418690-7b0aaa00844e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'; // Default
                        
                        foreach ($product_images as $key => $url) {
                            if (strpos($row["nombre"], $key) !== false) {
                                $image_url = $url;
                                break;
                            }
                        }
                        
                        echo '
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card product-card h-100">
                                <div class="product-image" style="background-image: url(\'' . $image_url . '\')">
                                    <div class="product-badge">' . $row["categoria_nombre"] . '</div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <i class="fas fa-paw animal-icon"></i>' . $row["nombre"] . '
                                    </h5>
                                    <p class="card-text flex-grow-1">' . $row["descripcion"] . '</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="product-price">$' . number_format($row["precio"], 2) . ' /kg</span>
                                            <small class="text-muted">Stock: ' . $row["stock"] . ' kg</small>
                                        </div>
                                        <button class="btn btn-safari w-100" onclick="agregarAlCarrito(' . $row["id_producto"] . ', \'' . $row["nombre"] . '\', ' . $row["precio"] . ')">
                                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p class="text-center">No hay productos disponibles.</p>';
                }
                $conn->close();
                ?>
            </div>
        </div>
    </section>

    <!-- Carrito -->
    <section id="carrito" class="py-5">
        <div class="container">
            <div class="cart-section">
                <h2 class="section-title text-center">
                    <i class="fas fa-shopping-cart me-2"></i>Tu Carrito de Compras
                </h2>
                <p class="text-center text-muted mb-4">Gestiona los kilos de carne que has seleccionado</p>
                
                <div id="carrito-vacio" class="text-center py-4" style="display: none;">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tu carrito está vacío</h5>
                    <p class="text-muted">Agrega algunos productos exóticos para comenzar</p>
                </div>
                
                <div id="carrito-contenido" style="display: none;">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio por kg</th>
                                    <th>Kilos</th>
                                    <th>Subtotal</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="carrito-items">
                                <!-- Los items del carrito se cargarán aquí -->
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-4">
                        <h4 class="text-success">Total: $<span id="total-carrito">0.00</span></h4>
                        <p class="text-muted">* Precios incluyen IVA. Envío calculado al finalizar</p>
                        <button class="btn btn-safari btn-lg" onclick="realizarPedido()">
                            <i class="fas fa-check-circle me-2"></i>Finalizar Pedido
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario de Registro -->
    <section id="registro" class="py-5">
        <div class="container">
            <h2 class="section-title text-center">
                <i class="fas fa-user-edit me-2"></i>Completa tu Pedido
            </h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <form id="form-registro">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label">Nombre Completo *</label>
                                        <input type="text" class="form-control" id="nombre-cliente" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email-cliente" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono</label>
                                        <input type="text" class="form-control" id="telefono-cliente">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="direccion" class="form-label">Dirección de Envío *</label>
                                        <textarea class="form-control" id="direccion-cliente" rows="2" required></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-paw me-2"></i>Jungle Meat</h5>
                    <p class="mb-0">Carnes exóticas premium de la más alta calidad</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        <i class="fas fa-phone me-2"></i>+1 234 567 890<br>
                        <i class="fas fa-envelope me-2"></i>info@junglemeat.com
                    </p>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 Jungle Meat. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let carrito = [];

        function actualizarBadgeCarrito() {
            const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
            document.getElementById('cart-badge').textContent = totalItems;
        }

        function agregarAlCarrito(id, nombre, precio) {
            const itemExistente = carrito.find(item => item.id === id);

            if (itemExistente) {
                itemExistente.cantidad += 0.5; // Agregar medio kilo
            } else {
                carrito.push({ 
                    id: id, 
                    nombre: nombre, 
                    precio: precio, 
                    cantidad: 0.5 // Medio kilo por defecto
                });
            }

            actualizarCarrito();
            
            // Mostrar notificación
            const toast = document.createElement('div');
            toast.className = 'position-fixed bottom-0 end-0 p-3';
            toast.innerHTML = `
                <div class="toast show" role="alert">
                    <div class="toast-header">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong class="me-auto">Producto agregado</strong>
                        <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
                    </div>
                    <div class="toast-body">
                        Se agregó ${nombre} al carrito
                    </div>
                </div>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        function actualizarCarrito() {
            const container = document.getElementById('carrito-items');
            const totalElement = document.getElementById('total-carrito');
            const carritoVacio = document.getElementById('carrito-vacio');
            const carritoContenido = document.getElementById('carrito-contenido');
            
            container.innerHTML = '';
            let total = 0;

            if (carrito.length === 0) {
                carritoVacio.style.display = 'block';
                carritoContenido.style.display = 'none';
            } else {
                carritoVacio.style.display = 'none';
                carritoContenido.style.display = 'block';

                carrito.forEach(item => {
                    const subtotal = item.precio * item.cantidad;
                    total += subtotal;

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${item.nombre}</td>
                        <td>$${item.precio.toFixed(2)}/kg</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-secondary" onclick="cambiarCantidad(${item.id}, -0.5)">-0.5</button>
                                <button class="btn btn-outline-dark" disabled>${item.cantidad} kg</button>
                                <button class="btn btn-outline-secondary" onclick="cambiarCantidad(${item.id}, 0.5)">+0.5</button>
                            </div>
                        </td>
                        <td class="fw-bold">$${subtotal.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="eliminarDelCarrito(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    container.appendChild(row);
                });
            }

            totalElement.textContent = total.toFixed(2);
            actualizarBadgeCarrito();
        }

        function cambiarCantidad(id, cambio) {
            const item = carrito.find(item => item.id === id);
            if (item) {
                item.cantidad += cambio;
                if (item.cantidad <= 0) {
                    eliminarDelCarrito(id);
                } else {
                    actualizarCarrito();
                }
            }
        }

        function eliminarDelCarrito(id) {
            carrito = carrito.filter(item => item.id !== id);
            actualizarCarrito();
        }

        function realizarPedido() {
            if (carrito.length === 0) {
                alert('El carrito está vacío');
                return;
            }

            const nombre = document.getElementById('nombre-cliente').value;
            const email = document.getElementById('email-cliente').value;
            const direccion = document.getElementById('direccion-cliente').value;

            if (!nombre || !email || !direccion) {
                alert('Por favor completa todos los datos del formulario de registro');
                document.getElementById('registro').scrollIntoView({ behavior: 'smooth' });
                return;
            }

            // Enviar datos al servidor
            const formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('email', email);
            formData.append('direccion', direccion);
            formData.append('carrito', JSON.stringify(carrito));

            fetch('procesar_pedido.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('¡Pedido realizado con éxito! ID del pedido: ' + data.pedido_id + '\nTotal: $' + document.getElementById('total-carrito').textContent);
                    carrito = [];
                    actualizarCarrito();
                    document.getElementById('form-registro').reset();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error al procesar el pedido: ' + error);
            });
        }

        // Inicializar carrito
        document.addEventListener('DOMContentLoaded', actualizarCarrito);
    </script>
</body>
</html>