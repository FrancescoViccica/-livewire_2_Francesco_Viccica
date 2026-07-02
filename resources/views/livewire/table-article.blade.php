<div>
    {{-- @dd($articles) --}}

    @if (session()->has('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
    @endif

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10">

                <table class="table">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Titolo</th>
                  <th scope="col">Sottotitolo</th>

                  @auth
                  <th scope="col">Gestisci</th>
                  @endauth

                </tr>
              </thead>
              <tbody>
                @foreach ($articles as $article )
                    
                <tr>
                  <th scope="row">{{$article->id}}</th>
                  <td>{{ $article->title }}</td>
                  <td>{{ $article->subtitle }}</td>
                  
                  <td>
                    @auth
                      
                    <a href="{{route('article.show', compact('article'))}}" class="btn btn-outline-info">Mostra</a>
                    <a href="{{ route('article.edit', compact('article')) }}" class="btn btn-outline-warning">Modifica</a>
                    <button wire:click="destroy({{ $article }})" class="btn btn-outline-danger">Elimina</button>
                    
                    @endauth
                  </td>

                </tr>

                @endforeach 

                
              </tbody>
            </table>

            </div>
        </div>
    </div>

</div>
