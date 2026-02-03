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
<h1>Servizi</h1>

<div class="container mt-5">
  <div class="row">
    @foreach($servizi as $servizio)
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="{{ $servizio['immagine'] }}" class="card-img-top" alt="{{ $servizio['nome'] }}">
          <div class="card-body">
            <h5 class="card-title">{{ $servizio['nome'] }}</h5>
            <p class="card-text">{{ $servizio['descrizione'] }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
</body>
</html>