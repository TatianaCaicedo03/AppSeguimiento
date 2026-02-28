@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form method="post" action ="{{route('Login.index')}}">
    @csrf {{-- Token de seguridad obligatorio en Laravel --}}
    <input type="hidden" name="codigo" value=''{{csrf_token()}}">

    <label for="usuario">USUARIO:</label>
    <input type="text" name="usuario" id="usuario" required>
    <label for="codigo">pasaword:</label>
    <input type="text" name="codigo" id="codigo" required>
@endsection
