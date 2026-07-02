<div>
<div>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                
                @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
                @endif
                
                <form class="shadow p-5 rounded-5 bg-secondary-subtle" enctype="multipart/form-data" wire:submit="updateArticle">
                
                    <!-- Campo Titolo -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo dell'articolo</label>
                        <input wire:model.blur="title" type="text" class="form-control" id="title">
                        <div class="text-danger fw-bold"> @error('title') {{ $message }} @enderror</div>
                    </div>
                    
                    <!-- Campo Sottotitolo -->
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo dell'articolo</label>
                        <input wire:model="subtitle" type="text" class="form-control" id="subtitle">
                        <div class="text-danger fw-bold"> @error('subtitle') {{ $message }} @enderror</div>
                    </div>

                    <!-- Il tag </div> in più che era qui è stato rimosso -->
                    
                    <!-- Campo Testo -->
                    <div class="mb-3">
                        <label for="body" class="form-label">Testo</label>
                        <textarea wire:model="body" id="body" class="form-control" cols="30" rows="10"></textarea>
                        <div class="text-danger fw-bold"> @error('body') {{ $message }} @enderror</div>
                    </div>
                    
                    <div class="mb-3">
                    <label for="img" class="form-label">Inserisci immagine</label>
                    <input wire:model="img" type="file" class="form-control d-flex me-3 " id="img">
                    <div class="text-danger fw-bold"> @error('img') {{ $message }} @enderror</div>
                </div>

                    <button type="submit" class="btn btn-primary">Modifica Articolo</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
