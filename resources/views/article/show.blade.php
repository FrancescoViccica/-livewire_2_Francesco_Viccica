<x-layout>
    
    {{-- @if (session()->has('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif --}}
    
    <div class="container-fluid min-vh-100 masthead"> <!-- Modificato vh-100 in min-vh-100 per evitare che il testo lungo tagli la pagina -->
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-5 text-center">Articolo: {{ $article->title }}</h1>
            </div>
        </div>
        
        <div class="row justify-content-center mt-4">
            <div class="col-10 col-md-6">
                <div class="card mb-3 shadow">
                    
                    <livewire:card-article
                    :article=$article
                    />
                    
                </div>
            </div>
        </div>
    </div>
</div>

</x-layout>
