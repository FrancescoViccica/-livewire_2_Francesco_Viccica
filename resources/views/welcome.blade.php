<x-layout>

@if (session()->has('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif

<div class="container-fluid masthead vh-100">
    <div class="row h-75 justify-content-center align-items-center mb-3">
        <div class="col-12">
            <h1 class="display-4 text-center "> Homepage </h1>
        </div>
    </div>
</div>





</x-layout>