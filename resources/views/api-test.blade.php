<!DOCTYPE html>
<html>
<head>
    <title>Prueba API</title>
</head>
<body>

    <h1>Consumir API Laravel</h1>

    <button onclick="cargarProductos()">
        Obtener Productos API
    </button>

    <pre id="resultado"></pre>

    <script>
        async function cargarProductos() {

            const token = '1|IBLsqEzxdoJl4chb0wl3qDHY5c5JIBf1r7OEHq4Xd1591b98';

            const response = await fetch('http://127.0.0.1:8000/api/products', {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            document.getElementById('resultado').innerText =
                JSON.stringify(data, null, 2);
        }
    </script>

</body>
</html>