<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Nota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h1 class="mb-4">Nova Nota</h1>
    <form action="{{ route('notes.update', $note) }}" method="POST">
        @csrf
        @method('PUT')
        <input class="form-control mb-3" type="text" name="titulo" value="{{ $note->titulo }}">
        <textarea class="form-control mb-3" name="conteudo">{{ $note->conteudo }}</textarea>
        <button class="btn btn-success w-100" type="submit">Salvar</button>
    </form>
</body>
</html>
