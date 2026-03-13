<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Hero</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">


    <div class="bg-secondary-subtle py-4 px-4">
        <h1 class="fw-bold">Character Dictionary</h1>
    </div>

    
    <div class="container mt-5" style="max-width:900px;">

        <h2 class="fw-bold mb-4">Create Hero</h2>

        <form action="{{ route('hero.store') }}" method="POST">
            @csrf

            
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Name">
            </div>

        
            <div class="mb-3">
                <label class="form-label">Power</label>
                <input
                    type="string"
                    name="power"
                    class="form-control"
                    placeholder="Power">
            </div>

            
            <div class="mb-4">
                <label class="form-label">Universe</label>
                <input
                    type="string"
                    name="universe"
                    class="form-control"
                    placeholder="Universe">
            </div>


        
            <button type="submit" class="btn btn-outline-dark">
                Add Character
            </button>

            <a href="{{ route('hero-view') }}" class="btn btn-outline-danger">
                Cancel
            </a>

        </form>

    </div>

</body>

</html>