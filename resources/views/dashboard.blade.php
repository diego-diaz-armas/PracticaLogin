<h1>Dashboard</h1>

<p>Hola {{ auth()->user()->name }}</p>

<form method="POST" action="{{ route('notas.store') }}">
    @csrf
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="contenido" placeholder="Escribe tu nota" required></textarea>
    <label>
        <input type="checkbox" name="publica" checked> Pública
    </label>
    <button type="submit">Crear nota</button>
</form>
