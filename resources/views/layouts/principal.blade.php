<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA==
                                 " crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="icon" type="image/png" href="{{ asset('Sesi-SP.jpg') }}">
    <title>@yield('title')</title>
    @vite('resources/css/footer.css')
    @vite('resources/js/logout.js')
</head>

<body style="background-color: #808080;">

    <nav class="navbar navbar-expand-lg" data-bs-theme="dark" style="background-color: #595959;">
        <div class="container-fluid ps-1">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('Sesi-SP.jpg') }}" alt="Bootstrap" width="100" height="34">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('Index') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Administração</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('PainelGeral') }}">Painel Geral</a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('tabela_teste') }}">Tabela</a></li>
                            <li><a class="dropdown-item" href="{{ route('Tabela_veiculo') }}">Tabela de Veiculos</a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('config') }}">Configurações</a></li>
                        </ul>
                    </li>

                </ul>
                <div class="d-flex align-items-center gap-2 ms-lg-auto">
                    <div class="d-flex align-items-center gap-1 rounded-pill bg-dark bg-opacity-10 px-3 py-1">
                        @if ($usuario->imagem)
                            <img src="{{ Storage::url($usuario->imagem) }}" alt="Foto de {{ $usuario->nome }}"
                                class="rounded-circle border border-2 border-light object-fit-cover" width="40"
                                height="40">
                        @endif

                        <span class="text-white fw-semibold">
                            {{ $usuario->nome ?? '' }}
                        </span>
                    </div>

                    <button type="button" id="sair" class="btn btn-outline-light btn-sm rounded-pill px-2">
                        Sair
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
    <footer class="footer mt-auto py-3 w-100">
        <strong>PARKSESI © 2026</strong>
        <div>Sistema de Controle de Estacionamento — SESI</div>
        <div class="links">
            <a href="#">Suporte</a> |
            <a href="#">Política de Privacidade</a>
        </div>
    </footer>


</body>

</html>
