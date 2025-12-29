// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // Agregar event listeners después de que existan los elementos
    const filtrarBtn = document.getElementById('filtrarBtn');
    const busqueda = document.getElementById('busqueda');
    const reservar = document.querySelector('form[action="reservar"]');
    
    if (filtrarBtn) {
        filtrarBtn.addEventListener('click', filtrarVehiculos);
    }
    
    if (busqueda) {
        busqueda.addEventListener('input', filtrarVehiculos);
    }
    
    if (reservar) {
        reservar.addEventListener('submit', async function(event) {
            event.preventDefault(); // Prevenir envío normal del formulario
            
            const select = document.getElementById('vehiculo');
            const inicio = document.getElementById('inicio');
            const fin = document.getElementById('fin');
            const today = new Date().toISOString().split('T')[0];
            
            let isValid = true;
            
            // Validaciones
            if (!select || select.value === '') {
                alert('Por favor, selecciona un vehículo.');
                isValid = false;
            }
            
            if (!inicio || !fin || inicio.value === '' || fin.value === '') {
                alert('Por favor, completa las fechas de inicio y fin.');
                isValid = false;
            }
            
            if (inicio && fin && (inicio.value < today || fin.value < today)) {
                alert('Las fechas de inicio y fin deben ser posteriores a la fecha actual.');
                isValid = false;
            }
            
            if (inicio && fin && inicio.value > fin.value) {
                alert('La fecha de inicio debe ser anterior a la fecha de fin.');
                isValid = false;
            }
            
            // Si todo es válido, enviar al servidor
            if (isValid && select && inicio && fin) {
                try {
                    // Crear objeto FormData con los datos del formulario
                    const formData = new FormData();
                    formData.append('vehiculo', select.value);
                    formData.append('inicio', inicio.value);
                    formData.append('fin', fin.value);
                    
                    // Enviar datos al servidor PHP
                    const response = await fetch('enviar_correo.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.text();
                    
                    if (response.ok) {
                        alert('Reserva realizada con éxito. Correo enviado.');
                        // Opcional: resetear el formulario
                        reservar.reset();
                    } else {
                        alert('Error al procesar la reserva: ' + result);
                    }
                    
                } catch (error) {
                    alert('Error de conexión: ' + error.message);
                }
            }
        });
    }
});

//filtrar vehículos
function filtrarVehiculos() {
    const marca = document.getElementById('marca').value;
    const modelo = document.getElementById('modelo').value;
    const año = document.getElementById('año').value;
    const precio = document.getElementById('precio').value;
    const busqueda = document.getElementById('busqueda').value;

    fetch(`filtrar_vehiculos.php?marca=${marca}&modelo=${modelo}&año=${año}&precio=${precio}&busqueda=${busqueda}`)
        .then(response => response.json())
        .then(data => {
            console.log(data); // Para depurar
            const tbody = document.getElementById('vehiculosBody');
            tbody.innerHTML = '';
            data.forEach(row => {
                tbody.innerHTML += `
                    <tr>
                        <td>${row.idvehiculos}</td>
                        <td>${row.marca}</td>
                        <td>${row.modelo}</td>
                        <td>${row.año}</td>
                        <td>${row.precio}</td>
                        <td><img src='./imgs/passat.webp' alt='Imagen de ${row.marca} ${row.modelo}' style='max-width: 100px; height: 50px;'></td>
                    </tr>
                `;
            });
        });
}

window.addEventListener('DOMContentLoaded', filtrarVehiculos);
document.getElementById('filtrarBtn').addEventListener('click', filtrarVehiculos);
document.getElementById('busqueda').addEventListener('input', filtrarVehiculos);

