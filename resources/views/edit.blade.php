<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Edit Hero</h1>

    <form action="{{ route('update-hero', $hero->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $hero->name }}" required>
        </div>

        <div class="mb-3">
            <label for="power" class="form-label">Power</label>
            <input type="text" name="power" id="power" class="form-control" value="{{ $hero->power }}" required>
        </div>

        <div class="mb-3">
            <label for="universe" class="form-label">Universe</label>
            <input type="text" name="universe" id="universe" class="form-control" value="{{ $hero->universe }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('hero-view') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>