document.getElementById("calcular").addEventListener("click", function() {
    const cantidadStr = document.querySelector('input[placeholder="Ingrese cantidad"]').value;
    const precioStr = document.querySelector('input[placeholder="Ingrese precio"]').value;
    const cantNum = parseFloat(cantidadStr);
    const precNum = parseFloat(precioStr);
    
    if (isNaN(cantNum) || isNaN(precNum) || cantNum < 0 || precNum < 0) {
        alert("Los valores de cantidad y precio deben ser números positivos para calcular");
        return;
    }
    
    const total = cantNum * precNum;
    document.querySelector('input[placeholder=""]').value = total.toFixed(2);
});

document.getElementById("registrar").addEventListener("click", function() {
    const cliente = document.querySelector('input[placeholder="Ingrese nombre del cliente"]').value.trim();
    const producto = document.querySelector('input[placeholder="Ingrese producto"]').value.trim();
    const cantidad = document.querySelector('input[placeholder="Ingrese cantidad"]').value.trim();
    const precio = document.querySelector('input[placeholder="Ingrese precio"]').value.trim();
    const total = document.querySelector('input[placeholder=""]').value.trim();
    
    if (cliente === '' || producto === '' || cantidad === '' || precio === '') {
        alert("Complete todos los campos antes de registrar la venta");
        return;
    }
    
    if (cantidad.includes("-") || precio.includes("-")) {
        alert("No se permiten valores negativos");
        return;
    }
    
    const formData = new FormData();
    formData.append('cliente', cliente);
    formData.append('producto', producto);
    formData.append('cantidad', cantidad);
    formData.append('precio', precio);
    formData.append('total', total);
    
    fetch('guardar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        alert(data.mensaje);
        if (data.exito) {
            document.querySelector('form').reset();
            document.querySelector('input[placeholder=""]').value = '';
        }
    })
    .catch(error => {
        alert('Error al registrar la venta: ' + error);
    });
}); 

document.getElementById("listar").addEventListener("click", function() {
    window.open('listar.php', '_blank');
});

