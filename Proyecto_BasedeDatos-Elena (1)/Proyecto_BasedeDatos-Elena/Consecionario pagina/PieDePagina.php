<footer class="pie-de-pagina">

    <div class="pie-contenedor">

        <div class="pie-columna pie-marca">
            <h3>FERA MOTORS</h3>
            <p>
                Concesionaria de autos creada como proyecto educativo.
                Acá podés conocer nuestros modelos, crear tu cuenta
                y manejar tus datos personales de forma simple.
            </p>
        </div>

        <div class="pie-columna">
            <p>Proyecto HTML para base de datos.</p>
        </div>

        <div class="pie-columna">
            <h4>Integrantes</h4>
            <p>Adriel Fux</p>
            <p>Santino Mendez</p>
            <p>Elena Martinez</p>
            <p>Benicio Longo</p>
        </div>

    </div>

</footer>

<style>
    .pie-de-pagina {
        background-color: #000000;
        color: #cccccc;
        margin-top: 60px;
        font-size: 14px;
        font-family: Arial, sans-serif;
    }

    .pie-contenedor {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
        padding: 45px 20px 30px;
    }

    .pie-columna {
        flex: 1 1 150px;
    }

    .pie-marca {
        flex: 2 1 250px;
    }

    .pie-de-pagina h3 {
        color: #ffffff;
        font-size: 20px;
        letter-spacing: 2px;
        margin: 0 0 12px;
    }

    .pie-de-pagina h4 {
        color: #ffffff;
        font-size: 15px;
        margin: 0 0 12px;
    }

    .pie-de-pagina p {
        margin: 0 0 8px;
        line-height: 1.6;
    }
</style>