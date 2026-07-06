<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;


class EditArticle extends Component
{
	use WithFileUploads;
#[Validate('nullable|image')] 
public $img;

#[Validate('required', message: 'Il titolo è obbligatorio')]
public $title;

#[Validate('required', message: 'Il sottotitolo è obbligatorio')] 
public $subtitle;

#[Validate('required', message: 'Il corpo del testo è obbligatorio')] 
public $body;

public $article;

public function mount(){ // per valorizzare degli attributi nella visualizzazione del componente
    $this->title = $this->article->title;
    $this->subtitle = $this->article->subtitle;
    $this->body = $this->article->body;
}

public function updateArticle(){

$this->validate();

$this->article->update([
    'user_id'  => Auth::id(),
    'title' => $this->title,
    'subtitle' => $this->subtitle,
    'body' => $this->body,
    'img' => $this->img ? $this->img->store('img', 'public') : $this->article->img,
]);

return redirect()->route('article.index')->with('message', 'Articolo modificato correttamente.');

}






public function render()
{
return view('livewire.edit-article');
}
}
