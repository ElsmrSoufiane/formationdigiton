<!DOCTYPE html>
<html>
<head>
    <title>Supprimer eleve</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-md mx-auto">
        <nav class="flex space-x-4 mb-6 items-center">
            <a href="/" wire:navigate class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Liste</a>
            <a href="/ajouter" wire:navigate class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">Ajouter</a>
            @auth('admin')
            <a href="/actions" wire:navigate class="px-4 py-2 bg-indigo-500 text-white rounded-md hover:bg-indigo-600">Actions</a>
            @endauth
            <div class="ml-auto">
                @auth('admin')
                    <span class="text-gray-700 mr-4">Admin</span>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">Logout</button>
                    </form>
                @else
                    <a href="/login" wire:navigate class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Login</a>
                @endauth
            </div>
        </nav>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Supprimer un eleve</h1>
            <livewire:supprimer :eleveId="$eleveId" />
        </div>
    </div>
    @livewireScripts
</body>
</html>