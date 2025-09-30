@extends('layouts.app')

@section('title', 'Pedido y Checkout | SkateLife')

@section('content')
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-8 order-2 order-lg-1">
            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Productos de tu Pedido</span></h5>
            
            <div class="mb-5">
                <table class="table table-bordered text-center mb-0">
                    <thead class="bg-secondary text-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle" id="cart-items-body">
                        </tbody>
                </table>
            </div>

            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Detalles de Envío</span></h5>
            <div class="bg-light p-30 mb-5">
                <form id="checkout-form">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nombre Completo</label>
                            <input class="form-control" type="text" name="nombre_completo" placeholder="Juan Pérez" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email" placeholder="ejemplo@email.com" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Dirección de Envío</label>
                            <input class="form-control" type="text" name="direccion_envio" placeholder="123 Calle Principal" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Ciudad</label>
                            <input class="form-control" type="text" name="ciudad" placeholder="Bogotá" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Código Postal</label>
                            <input class="form-control" type="text" name="codigo_postal" placeholder="110111" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Notas Adicionales (Opcional)</label>
                            <textarea class="form-control" rows="3" name="notas_adicionales" placeholder="Dejar en portería, etc."></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4 order-1 order-lg-2 mb-5 mb-lg-0">
            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Resumen de la Orden</span></h5>
            <div class="bg-light p-30 mb-5">
                <div class="border-bottom">
                    <h6 class="mb-3">Total del Carrito</h6>
                    <div class="d-flex justify-content-between mb-3">
                        <h6>Subtotal</h6>
                        <h6 id="subtotal">$0.00</h6>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6 class="font-weight-medium">Envío</h6>
                        <h6 class="font-weight-medium" id="shipping-cost">$15.000</h6>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="d-flex justify-content-between mt-2">
                        <h5>Total a Pagar</h5>
                        <h5 id="grand-total">$0.00</h5>
                    </div>
                </div>
                <button class="btn btn-block btn-primary font-weight-bold my-3 py-3" id="confirm-order-btn">Confirmar Pedido</button>
                <div id="order-message" class="mt-2 text-center"></div>
            </div>
        </div>
    </div>
</div>

@verbatim
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cart = JSON.parse(localStorage.getItem("cart")) || [];
        const cartItemsBody = document.getElementById('cart-items-body');
        const subtotalElement = document.getElementById('subtotal');
        const shippingCost = 15000; // Costo de envío
        const grandTotalElement = document.getElementById('grand-total');
        const confirmBtn = document.getElementById('confirm-order-btn');
        const checkoutForm = document.getElementById('checkout-form');
        const orderMessage = document.getElementById('order-message');
        let grandTotal = 0;

        if (cart.length === 0) {
            cartItemsBody.innerHTML = '<tr><td colspan="4" class="text-danger">Tu carrito está vacío. Por favor, añade productos.</td></tr>';
            confirmBtn.disabled = true;
            return;
        }

        // 1. RENDERIZAR PRODUCTOS Y CALCULAR TOTALES
        let calculatedSubtotal = 0;
        cart.forEach(item => {
            const itemTotal = item.price * item.qty;
            calculatedSubtotal += itemTotal;
            
            const row = document.createElement('tr');
            // Usamos toLocaleString('es-CO') para formatear el número como moneda
            row.innerHTML = `
                <td class="align-middle">${item.name} (ID: ${item.id})</td>
                <td class="align-middle">$${item.price.toLocaleString('es-CO')}</td>
                <td class="align-middle">${item.qty}</td>
                <td class="align-middle">$${itemTotal.toLocaleString('es-CO')}</td>
            `;
            cartItemsBody.appendChild(row);
        });

        // 2. MOSTRAR TOTALES
        subtotalElement.textContent = `$${calculatedSubtotal.toLocaleString('es-CO')}`;
        grandTotal = calculatedSubtotal + shippingCost;
        grandTotalElement.textContent = `$${grandTotal.toLocaleString('es-CO')}`;

        // 3. ENVIAR ORDEN AL SERVIDOR (PHP)
        confirmBtn.addEventListener('click', (e) => {
            e.preventDefault();

            // Validar formulario (ejemplo básico)
            if (!checkoutForm.checkValidity()) {
                checkoutForm.reportValidity();
                return;
            }

            // Obtener datos del formulario usando FormData
            const formData = new FormData(checkoutForm);
            
            // PREPARAR LOS DATOS PARA ENVÍO
            const orderData = {
                client: {
                    nombre: formData.get('nombre_completo'),
                    email: formData.get('email'),
                },
                shipping: {
                    direccion: formData.get('direccion_envio'),
                    ciudad: formData.get('ciudad'),
                    postal: formData.get('codigo_postal'),
                    notas: formData.get('notas_adicionales'),
                    costo_envio: shippingCost
                },
                items: cart, // ARRAY DEL CARRITO
                total_pago: grandTotal
            };

            // ENVÍO CON FETCH (AJAX) a la ruta Laravel /checkout
            fetch("{{ route('checkout.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    orderMessage.innerHTML = "✅ ¡Pedido confirmado! Tu número de orden es: <b>" + data.order_id + "</b>";
                    orderMessage.classList.add("text-success");
                    
                    // LIMPIAR CARRITO
                    localStorage.removeItem("cart");
                    confirmBtn.disabled = true;
                    // Opcional: Redirigir después de 3 segundos
                    // setTimeout(() => window.location.href = "gracias.html", 3000);
                } else {
                    orderMessage.textContent = "❌ Error al procesar el pedido: " + data.message;
                    orderMessage.classList.add("text-danger");
                }
            })
            .catch(error => {
                orderMessage.textContent = "❌ Error de conexión con el servidor.";
                orderMessage.classList.add("text-danger");
                console.error("Error:", error);
            });
        });
    });
</script>
@endverbatim
@endsection
