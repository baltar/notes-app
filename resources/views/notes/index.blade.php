<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Notas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1 class="mb-4">Minhas Notas</h1>
    <a class="btn btn-primary mb-4" href="{{ route('notes.create') }}">Nova Nota</a>

    @foreach($notes as $note)
    <div class="card p-3 mb-3">
        <h2>{{ $note->titulo }}</h2>
        <p>{{ $note->conteudo }}</p>
        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('notes.destroy', $note) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Deletar</button>
            </form>
        </div>
    </div>
    @endforeach
</body>
</html>
