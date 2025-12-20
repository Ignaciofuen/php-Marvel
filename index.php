
<?php

    const API_URL = "https://whenisthenextmcufilm.com/api";
    #inicializar una nueva sesion curl; ch = curl handle
    $ch = curl_init(API_URL);
    #RECIBIR RESULTADO Y NO MOSTRARO EN PANTALLA 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    #ejecutar la sesion curl y guardamos
    $result = curl_exec($ch);
    if ($result === false) {
        die("Error en la llamada a la API: " . curl_error($ch));
    }

    $data = json_decode($result, true);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Próxima película del MCU</title>
    <!-- Centered viewport -->
    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css"
    >
    <link rel = "stylesheet" href = "styles.css">
    

</head>
<body>

<div class = "bg"> </div>
<main class="container">
    <div class = "espaciado">
    <br></br>
    </div>
    <h1>La próxima película del MCU es:</h1>
    <h2 class="animated-title"> <?php echo htmlspecialchars($data['title']); ?></h2>
    <div class="card">
        <img src="<?php echo $data['poster_url']; ?>" alt="Poster de la próxima película del MCU" style="max-width: 300px; border-radius: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">
    </div>
    <div class="hgroup" >
        <h4>Fecha de estreno:</h4>
        <p><?php echo $data['release_date']; ?></p>
        <h4>La siguiente película después de esta es:</h4>
        <p><?php echo $data['following_production']['title']; ?></p>
    </div>


</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
<script src="splittext-js/src/text-anim.js"></script>
</body>
</html>
