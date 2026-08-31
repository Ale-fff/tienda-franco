<?php
// Configuración básica e información de la tienda
$nombre_tienda = "Tienda Franco";
$titulo_pagina =$nombre_tienda . " | Lo mejor en tecnología";

// Arreglo de productos destacados (en producción estos datos vendrían de MySQL)
$productos = [
    [
        "id" => 1,
        "nombre" => "Laptop Gaming Pro 15\"",
        "precio" => 1250.00,
        "categoria" => "Computadoras",
        "imagen" => "https://via.placeholder.com/300x200?text=Laptop+Gaming"
    ],
    [
        "id" => 2,
        "nombre" => "Smartphone OLED 128GB",
        "precio" => 699.99,
        "categoria" => "Celulares",
        "imagen" => "https://via.placeholder.com/300x200?text=Smartphone"
    ],
    [
        "id" => 3,
        "nombre" => "Auriculares Bluetooth Noise Cancelling",
        "precio" => 149.50,
        "categoria" => "Audio",
        "imagen" => "https://via.placeholder.com/300x200?text=Auriculares"
    ],
    [
        "id" => 4,
        "nombre" => "Monitor 4K UHD 27\"",
        "precio" => 320.00,
        "categoria" => "Monitores",
        "imagen" => "https://via.placeholder.com/300x200?text=Monitor+4K"
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #1e293b; }
        header { background-color: #0f172a; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        header .logo { font-size: 1.5rem; font-weight: bold; color: #38bdf8; }
        nav a { color: #f1f5f9; text-decoration: none; margin-left: 1.5rem; transition: color 0.2s; }
        nav a:hover { color: #38bdf8; }
        .hero { background: linear-gradient(135deg, #1e293b, #0f172a); color: white; text-align: center; padding: 4rem 1rem; }
        .hero h2 { font-size: 2.2rem; margin-bottom: 0.5rem; }
        .container { max-width: 1200px; margin: 2.5rem auto; padding: 0 1rem; }
        .grid-productos { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .card img { width: 100%; height: 180px; object-fit: cover; }
        .card