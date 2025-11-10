<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;

class Categories extends Component
{
    public $name, $slug, $description, $category_id;
    public $updateMode = false;

    protected $rules = [
        'name' => 'required|min:3',
        'slug' => 'required|unique:categories,slug',
    ];

    public function render()
    {
        return view('livewire.categories', [
            'categories' => Category::latest()->get()
        ]);
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->slug = '';
        $this->description = '';
    }

    public function store()
    {
        $this->validate();
        Category::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
        ]);

        session()->flash('message', 'Categoría creada correctamente.');
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->category_id = $id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|min:3',
            'slug' => 'required|unique:categories,slug,' . $this->category_id,
        ]);

        $category = Category::find($this->category_id);
        $category->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
        ]);

        session()->flash('message', 'Categoría actualizada correctamente.');
        $this->resetInputFields();
        $this->updateMode = false;
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        session()->flash('message', 'Categoría eliminada.');
    }
}
