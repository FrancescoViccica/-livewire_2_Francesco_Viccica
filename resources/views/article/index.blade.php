<x-layout>
    
    {{-- @if (session()->has('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif --}}
    
    <div class="container-fluid masthead">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-5 text-center">Tutti gli articoli</h1>
            </div>
        </div>

<livewire:table-article/>

</x-layout>