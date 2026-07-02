<div>
    <!-- Controllo: mostra l'immagine solo se è stata effettivamente caricata -->
   
    @if($article->img)
    <img src="{{ Storage::url($article->img) }}" class="card-img-top object-cover " style="max-height: 400px;" alt="Immagine di {{ $article->title }}">
    @else
    <!-- Opzionale: un'immagine di fallback se l'articolo non ha una foto -->
    <div class="bg-secondary text-white text-center py-5 rounded-top">
        <p class="mb-0">Nessuna immagine disponibile per questo articolo</p>
    </div>
    @endif
    
    <div class="card-body">
        <h5 class="card-title fw-bold">{{ $article->title }}</h5>
        <h6 class="card-subtitle mb-2 text-muted">{{ $article->subtitle }}</h6>
        <hr>
        <p class="card-text" style="white-space: pre-line;">{{ $article->body }}</p>
        
        <!-- Opzionale: Mostra l'autore dell'articolo se hai la relazione configurata -->
        @if($article->user)
        <p class="card-text mt-3"><small class="text-muted">Scritto da: {{ $article->user->name }}</small></p>
        @endif
    </div>
    