<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selfwork Laravel 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-success">
  <a class="navbar-brand" href="{{ route('home') }}">Home</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="{{ route('chisiamo') }}">Chi siamo</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('servizi') }}">Servizi</a>
      </li>
  </div>
</nav>
<h1>Chi siamo</h1>
<div class="container">
    <div class="row">
       @foreach ($users as $user)
        <div class="card" style="width: 18rem;">
  <img src="https://picsum.photos/400/250" class="card-img-top" alt="immagine casuale">
  <div class="card-body">
    <h5 class="card-title">{{ $user['name'] }}</h5>
    <p class="card-text">{{ $user['role'] }}</p>
    <a href="{{ route('chisiamo.detail', ['name' => $user['name']]) }}" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
       @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
</body>
</html>