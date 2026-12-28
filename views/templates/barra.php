<div class="barra">
    <p>Hola: <?php echo $nombre ?? '';  ?> </>
    </p>
    <a class="boton" href="/logout">Cerrar sesion</a>
</div>


<?php if (isset($_SESSION['admin']) && $_SESSION['admin']) { ?>

    <div class="barra-servicios">
        <a href="/admin" class="boton">Ver sitas</a>
        <a href="/servicios" class="boton">Ver servicios</a>
        <?php if (!isDemoAccount()) { ?>
            <a href="/servicios/crear" class="boton">Nuevo servicio</a>
        <?php } ?>
    </div>

<?php } ?>