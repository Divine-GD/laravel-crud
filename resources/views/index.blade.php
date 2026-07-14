<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CRUD</title>
</head>
<body>
    <h1>Laravel CRUD</h1>
    <p>Welcome to the Laravel CRUD application!</p>

    <a href="/create" wire:navigate.hover class="btn btn-primary">
     Create Items
    </a>
    <a href="/read" wire:navigate.hover class="btn btn-secondary">
     Read Items
    </a>
</body>
</html>