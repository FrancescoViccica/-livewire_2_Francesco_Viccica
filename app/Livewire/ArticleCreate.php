<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ArticleCreate extends Component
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

public function store(){

$this->validate();

Article::create([
    
'user_id'  => auth()->id(),
'title' => $this->title,
'subtitle' => $this->subtitle,
'body' => $this->body,
'img'=> $this->img ? $this->img->store('img', 'public') : null,
]);

// per far tornare i campi vuoti dopo la creazione dell'articolo

return redirect()->route('homepage')->with('message', 'Articolo creato correttamente.');
// $this->clearForm();
// $this->reset();

// session()->flash('message', 'Articolo creato correttamente.');
}

// protected function clearForm(){
// $this->title = '';
// $this->subtitle = '';
// $this->body = '';
// $this->img = null;
// }

public function render()
{
return view('livewire.article-create');
}
}
