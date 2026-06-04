<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container d-flex justify-content-between align-items-center">
      {{-- Menú centrado --}}
      <div class="navbar-nav mx-auto text-center">
          <a class="nav-item nav-link" href="{{ route('inicio') }}">{{ __('idioma.inicio') }}</a>
          <a class="nav-item nav-link" href="{{ route('buscar') }}">{{ __('idioma.explorar') }}</a>

          @auth
              @if(Auth::user())
                  <a class="nav-item nav-link" href="{{ route('buscadorInterno') }}">{{ __('idioma.buscarInterno') }}</a>
                  <a class="nav-item nav-link" href="{{ route('misListas') }}">{{ __('idioma.MisListas') }}</a>
                  <a class="nav-item nav-link" href="{{ route('premium') }}">{{ __('idioma.premium') }}</a>
              @endif
          @endauth

          @auth
              @if(Auth::user()->rol == 'admin')
                  <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ __('idioma.adminPanel') }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="{{ route('planSuscripcion') }}">{{ __('idioma.planSuscripcion') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('artistas') }}">{{ __('idioma.artistas') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('generos') }}">{{ __('idioma.generos') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('canciones') }}">{{ __('idioma.canciones') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('listasReproduccion') }}">{{ __('idioma.listasReproduccion') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('usuarios') }}">{{ __('idioma.usuarios') }}</a></li>
                    </ul>
                </div>
              @endif
          @endauth

          <a class="nav-item nav-link" href="{{ route('perfil') }}">{{ Auth::check() ? Auth::user()->name : __('idioma.Perfil') }}</a>
      </div>

      {{-- Botón de idioma --}}
      <div>
          <div class="dropdown">
              <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  🌍
              </button>
              <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="{{ route('idioma', 'es') }}">
                  <img src="https://flagcdn.com/w40/es.png" width="20" class="me-2"> {{ __('idioma.spanish') }}
                </a>
                <a class="dropdown-item" href="{{ route('idioma', 'en') }}">
                    <img src="https://flagcdn.com/w40/gb.png" width="20" class="me-2"> {{ __('idioma.english') }}
                </a>
                <a class="dropdown-item" href="{{ route('idioma', 'gl') }}">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/64/Flag_of_Galicia.svg/40px-Flag_of_Galicia.svg.png" width="20" class="me-2"> {{ __('idioma.galician') }}
                </a>              
              </div>
          </div>
      </div>
  </div>
</nav>
