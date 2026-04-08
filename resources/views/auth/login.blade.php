<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login - Aplikasi Parkir</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <style> 
        body { background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; } 
        .card-login { width: 400px; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); } 
    </style> 
</head> 
<body> 
 
<div class="card card-login bg-white"> 
    <h3 class="text-center mb-4">E-Parking</h3> 
     
    @if($errors->any()) 
        <div class="alert alert-danger"> 
            {{ $errors->first() }} 
        </div> 
    @endif 
 
    <form action="{{ url('/login') }}" method="POST"> 
        @csrf 
        <div class="mb-3"> 
            <label class="form-label">Username</label> 
            <input type="text" name="username" class="form-control" required autofocus> 
        </div> 
        <div class="mb-3"> 
            <label class="form-label">Password</label> 
            <input type="password" name="password" class="form-control" required> 
        </div> 
        <button type="submit" class="btn btn-primary w-100">Masuk</button> 
    </form> 
    <div class="text-center mt-3 text-muted"> 
        <small>&copy; 2026 Aplikasi Parkir</small> 
    </div> 
</div> 
 
</body> 
</html>