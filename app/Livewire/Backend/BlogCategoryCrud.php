<?php

namespace App\Livewire\Backend;

use App\Models\BlogCategory;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;

class BlogCategoryCrud extends Component
{
    public $categoryId = null;
    public $nom = '';
    public $description = '';
    public $couleur = '#28a6d8';

    protected function rules(): array
    {
        return [
            'nom' => 'required|string|max:100|unique:blog_categories,nom,'.($this->categoryId ?? 'NULL'),
            'description' => 'nullable|string|max:500',
            'couleur' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }

    protected $messages = [
        'nom.required' => 'Le nom est obligatoire.',
        'nom.unique' => 'Cette catégorie existe déjà.',
    ];

    public function edit(int $id): void
    {
        $category = BlogCategory::findOrFail($id);
        $this->categoryId = $category->id;
        $this->nom = $category->nom;
        $this->description = $category->description;
        $this->couleur = $category->couleur;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        BlogCategory::updateOrCreate(['id' => $this->categoryId], [
            'nom' => trim($this->nom),
            'description' => $this->description ?: null,
            'couleur' => $this->couleur,
        ]);

        session()->flash('message', $this->categoryId ? 'Catégorie modifiée.' : 'Catégorie ajoutée.');
        $this->cancel();
    }

    public function cancel(): void
    {
        $this->reset(['categoryId', 'nom', 'description', 'couleur']);
        $this->resetErrorBag();
    }

    public function delete(int $id): void
    {
        LivewireAlert::title('Supprimer la catégorie')
            ->text('Les articles de cette catégorie seront conservés, sans catégorie.')
            ->asConfirm()
            ->onConfirm('deleteItem', ['id' => $id])
            ->show();
    }

    public function deleteItem($data): void
    {
        BlogCategory::whereKey($data['id'] ?? null)->first()?->delete();
        LivewireAlert::title('Succès')->text('Catégorie supprimée.')->success()->timer(3000)->show();
    }

    public function render()
    {
        return view('livewire.backend.blog-category-crud', [
            'categories' => BlogCategory::withCount('posts')->orderBy('nom')->get(),
        ])->layout('layouts.defaultbackend', ['title' => 'Blog - Catégories']);
    }
}
