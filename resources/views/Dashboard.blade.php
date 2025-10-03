<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center">
        <h2>Welcome, {{Auth::user()->name}} </h2>

        <form action="{{route('Customer Logout')}}" >
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">Dashboard Overview</h5>
            <p class="card-text">This is your secure dashboard.</p> 
            
        </div>
    </div>
</div>
</body>
</html>
