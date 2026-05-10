<!DOCTYPE html>
<html>
<head>
    <title>Mes Tâches</title>
</head>
<body>
    <h1>Mes Tâches</h1>
    
    <span>Connecté : {{ auth()->user()->name }}</span>
    
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>

    <br><br>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('tasks.create') }}">Nouvelle tâche</a>

    <ul>
        @forelse($tasks as $task)
            <li>
                <strong>{{ $task->title }}</strong>
                {{ $task->completed ? '✅' : '❌' }}
                
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}">Modifier</a>
                @endcan

                @can('delete', $task)
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                @endcan
            </li>
        @empty
            <p>Aucune tâche. <a href="{{ route('tasks.create') }}">Créer votre première tâche</a></p>
        @endforelse
    </ul>
</body>
</html>