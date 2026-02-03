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
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-7">
      <h1 class="display-5 fw-bold text-success">
        Cresciamo il Subbuteo.<br>
        Prepariamo gli Atleti.
      </h1>

      <p class="lead mt-3">
        <strong>ASD Foggia Calcio Tavolo</strong> è un punto di riferimento per il
        <strong>subbuteo e calcio tavolo agonistico</strong>.
        Uniamo esperienza, passione e competenza per accompagnare
        atleti e organizzatori verso tornei di alto livello.
      </p>

      <p>
        Tre figure specializzate, un solo obiettivo:
        <strong>migliorare la qualità tecnica, organizzativa e sportiva</strong>
        del movimento.
      </p>

      <a href="{{ route('chisiamo') }}" class="btn btn-success btn-lg mt-3">
        Scopri chi siamo
      </a>
    </div>

    <div class="col-md-5 text-center">
      <img src="https://picsum.photos/500/350"
           class="img-fluid rounded shadow"
           alt="Calcio Tavolo">
    </div>
  </div>
</div>

<div class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-4">A chi ci rivolgiamo</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-success">Atleti</h5>
            <p class="card-text">
              Giocatori di ogni livello che vogliono migliorare tecnica,
              concentrazione e preparazione in vista dei tornei ufficiali.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-success">Società Sportive</h5>
            <p class="card-text">
              ASD e club che desiderano supporto nella crescita dei propri
              atleti o nell’organizzazione di eventi competitivi.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-success">Organizzatori di Tornei</h5>
            <p class="card-text">
              Enti e associazioni che vogliono strutturare tornei
              regolamentari, professionali e di qualità.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container py-5">
  <h2 class="text-center mb-4">Tre competenze, una visione comune</h2>

  <p class="text-center mb-5">
    All’interno di ASD Foggia Calcio Tavolo operano tre figure
    complementari, ognuna con un ruolo chiave nello sviluppo
    tecnico e organizzativo del subbuteo.
  </p>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm text-center">
        <img src="https://picsum.photos/300/200" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title">Area Tecnica</h5>
          <p class="card-text">
            Allenamenti mirati, preparazione pre-torneo,
            analisi del gioco e sviluppo delle abilità individuali.
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm text-center">
        <img src="https://picsum.photos/300/200" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title">Area Organizzativa</h5>
          <p class="card-text">
            Supporto completo per l’organizzazione di tornei:
            regolamenti, logistica, gestione iscrizioni e calendario.
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm text-center">
        <img src="https://picsum.photos/300/200" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title">Area Relazioni e Comunicazione</h5>
          <p class="card-text">
            Promozione degli eventi, rapporti con atleti e società,
            comunicazione sportiva e valorizzazione del movimento.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="bg-success text-white py-5">
  <div class="container text-center">
    <h2 class="mb-3">Vuoi prepararti a un torneo o organizzarne uno?</h2>
    <p class="mb-4">
      Siamo pronti a supportarti con competenza, esperienza e passione.
    </p>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    
</body>
</html>