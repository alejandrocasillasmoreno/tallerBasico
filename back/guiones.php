<?php
$productos = [
    [
        "nombre" => "Auriculares Bluetooth",
        "precio" => 29.99,
        "url" => "https://via.placeholder.com/300x300.png?text=Auriculares",
        "stock" => 15,
        "descripcion" => "Auriculares inalámbricos con cancelación de ruido."
    ],
];
$productos2 = [
    [
        "nombre" => "Auriculares Bluetooth",
        "precio" => 29.99,
        "url" => "https://via.placeholder.com/300x300.png?text=Auriculares",
        "stock" => 15,
        "descripcion" => "Auriculares inalámbricos con cancelación de ruido."
    ],
];
var_dump($producto);

$frutas=["naranja", "pera" ,"manzana"];

foreach ($frutas as $fruta)
{
    echo $fruta;
}
foreach ($oProducto as $p)
{
    echo $oProducto;
}
/*
$i = 0;

while($i<=5)
{
    echo $i;
    $i++;
}

$b=0;
do{

    echo $b;
$b++;
} while ($b<=5)



?>
<?php
$usuario = "admin";

$nombreUsuario="Carlos Basalto";
$edad = "45";
$estudios = "ingeniero";
?>
<?php
$nota = 5;

if ($nota>=10){
    echo "Sobresaliente";
}
else if ($notas>= 8)
{
    echo "Notable";
}
else if ($nota>= 6)
{
    echo "bien";
}
else if ($nota>= 5)
{
    echo "Suficiente";
}
else
{
    echo "Insuficiente";
}
//Diferencia entre print y echo es que print no puede imprimir un html y un echo no 

$dia="viernes";

switch($dia)
{
    case "viernes":
    $diadelasemana = "Hoy es viernes";
    default:
    $diadelasemana = "Hoy no es viernes";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mi Página con Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">MiSitio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
          <?php if ($usuario == "admin"): ?>
          <li class="nav-item"><a class="nav-link" href="#">Iniciar sesión</a></li>
          <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="#">Cerrar sesión</a></li>
           <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenido principal -->
<div class="container mt-5">
    <div class="card mb-3 shadow-sm">
        <div class="row g-0">
            <!-- Imagen del producto -->
            <div class="col-md-4">
                <img src="https://via.placeholder.com/300x300.png?text=Producto" 
                     class="img-fluid rounded-start" 
                     alt="Imagen del producto">
            </div>

            <!-- Información del producto -->
            <div class="col-md-8">
            <div class="card mb-3 shadow-sm">
                <div class="row g-0">
                <!-- Imagen del producto -->
                <dic class="col-mb-4">
                <img src="<?php echo $oProducto2["url"]; ?>" class="img-fluid rounded-start" alt="imagen del producto">
            <div>

            <!-- Información del producto -->
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $oProducto["nombre"]; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"> Precio: <?php echo $oProducto["precio"]; ?> €
                    <p class="card-text"><?php echo $oProducto["descripcion"]; ?></p>
                    <p class="text-success">Stock disponible: 12 unidades</p>
                    <a href="#" class="btn btn-primary">Añadir al carrito</a>
                </div>
            </div>
        </div>
    </div>
</div>
  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-3">
    <p>&copy; 2025 MiSitio - Todos los derechos reservados</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



<!-- array asociativo debe de tener nombre , precio , url , stock , descripción -->

?>
*/


