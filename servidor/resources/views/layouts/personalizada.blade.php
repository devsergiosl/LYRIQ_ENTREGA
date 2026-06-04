@include("layouts.cabeceira")
@include("layouts.menu")

<div class="container">
    @yield('contido')
</div>

@include("layouts.pe")

<style>
    body {
        background-color: #121212 !important;
        color: #E0E0E0 !important;
    }

    .carousel {
        margin: auto;
        text-align: center;
        max-width: 80%; /* Ajusta según el diseño */
    }
    .carousel-inner img {
        width: 50%;
        height: auto;
        object-fit: cover;
    }
    .navbar {
        background-color: #1E1E2E !important;
        border: 1px solid #1E1E2E !important;
    }

    .card {
        background-color: #1E1E2E !important;
        border: 1px solid #5A189A !important;
    }

    .btn-primary {
        background-color: #7B2CBF !important;
        border-color: #7B2CBF !important;
    }

    .btn-primary:hover {
        background-color: #5A189A !important;
        border-color: #5A189A !important;
    }

    .table-container {
        background-color: #1e1e2f;
        border-radius: 15px;
        padding: 20px;
        overflow: hidden;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
    }

    .table-dark {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 15px;
        overflow: hidden;
    }

    .table-dark th {
        background-color: #29294f;
        text-transform: uppercase;
        font-weight: bold;
        padding: 15px;
        text-align: center;
        color: #fff;
    }

    .table-dark td {
        padding: 15px;
        text-align: center;
        color: #ddd;
    }

    .table-dark tbody tr {
        background-color: #2d2d50;
        transition: background-color 0.3s ease-in-out;
    }

    .table-dark tbody tr:hover {
        background-color: #3b3b6b;
    }

    .btn-warning {
        background-color: rgb(50, 50, 207);
        border: none;
        color: #000;
        border-radius: 20px;
        padding: 8px 16px;
    }

    .btn-warning:hover {
        background-color: rgb(72, 72, 255);
    }

    .btn-danger {
        background-color: #d90429;
        border: none;
        border-radius: 20px;
        padding: 8px 16px;
    }

    .btn-danger:hover {
        background-color: #92071e;
    }

    .shadow-purple-bottom {
    box-shadow: 0px 6px 15px #3b3b6b; /* Sombra morada en la parte inferior */
    border: none; /* Elimina bordes */
    }

    /* Estilo del menú desplegable */
    .dropdown-menu {
        background: linear-gradient(to bottom, #000000, #3b3b6b); /* Negro a morado */
        border: none; /* Eliminar borde */
    }

    /* Estilo de los ítems del menú */
    .dropdown-menu .dropdown-item {
        color: #ffffff; /* Texto blanco */
        transition: background 0.3s;
    }

    /* Cambiar color cuando el mouse pasa por encima */
    .dropdown-menu .dropdown-item:hover {
        background: rgba(255, 255, 255, 0.2); /* Fondo semitransparente */
    }

</style>