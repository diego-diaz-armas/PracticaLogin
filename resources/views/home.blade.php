<h1>Notas públicas</h1>

{{-- Botones de login/registro o logout --}}
@if(auth()->check())
    <p>Bienvenido {{ auth()->user()->name }}</p>
    <a href="{{ route('dashboard') }}">Ir al Dashboard</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
@else
    <a href="{{ route('login.form') }}">Login</a> |
    <a href="{{ route('register.form') }}">Registro</a>
@endif

<hr>

{{-- Listado de notas --}}
@forelse($notas as $nota)
    @if($nota->publica)
        <div style="margin-bottom:15px;">
            <h3>{{ $nota->titulo }}</h3>
            <p>{{ $nota->contenido }}</p>
            <small>Por: {{ $nota->user->name }} | {{ $nota->created_at->diffForHumans() }}</small>
        </div>
    @endif
@empty
    <p>No hay notas aún.</p>
@endforelse
