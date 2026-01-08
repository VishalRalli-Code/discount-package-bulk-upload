<!DOCTYPE html>
<html>
<head>
    <title>Bulk CSV Import</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="width: 420px;">
        <div class="card-body">

            <h4 class="text-center mb-3">Bulk CSV Import</h4>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/import" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">CSV File</label>
                    <input type="file" name="csv" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">
                    Import Users
                </button>
            </form>

            <small class="text-muted d-block mt-3 text-center">
                CSV must contain <b>name</b> & <b>email</b>
            </small>

        </div>
    </div>
</div>

</body>
</html>
