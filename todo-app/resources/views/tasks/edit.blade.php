<!DOCTYPE html>
<html>
<head><title>Modifier Tâche</title></head>
<body>
    <h1>Modifier la Tâche</h1>
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $task->title }}" required><br><br>
        <textarea name="description">{{ $task->description }}</textarea><br><br>
        <label>
            <input type="checkbox" name="completed" {{ $task->completed ? 'checked' : '' }}>
            Terminée
        </label><br><br>
        <button type="submit">Modifier</button>
    </form>
    <a href="{{ route('tasks.index') }}">Retour</a>
</body>
</html>
