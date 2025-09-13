<h1>Login</h1>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <label>
        <input type="checkbox" name="remember"> Recordarme
    </label>
    <button type="submit">Ingresar</button>
</form>
<a href="{{ route('register.form') }}">Registrarme</a>
