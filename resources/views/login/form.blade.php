@if($mensagem = Session::get('error'))
    <div class="alert alert-danger">
        <p>{{ $mensagem }}</p>
    </div>
@endif

@if($errors->any())
    <p>{{$errors->first()}}</p>
@endif
<form action="{{route('login.auth')}}" method="POST">
    @csrf
    <label for="email">Email:</label>
    <input type="email" id="email" name="email">
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password">
    
    <button type="submit">Login</button>

</form>