<!DOCTYPE html>
<html>
<head><title>Nouvelle Tâche</title></head>
<body>
    <h1>Nouvelle Tâche</h1>
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Titre" required><br><br>
        <textarea name="description" placeholder="Description"></textarea><br><br>
        <button type="submit">Créer</button>
    </form>
    <a href="{{ route('tasks.index') }}">Retour</a>
</body>
</html>
