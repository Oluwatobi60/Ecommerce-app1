<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddProductComponent extends Component
{

    // Enable file uploads in Livewire
    use WithFileUploads;

    // Define public properties for product fields
    public $title, $description, $price, $image, $categories, $category_id;

    // Initialize categories on component mount
    public function mount()

    {

        $this->categories = Category::all();

    }

    // Validate and save the new product
    public function saveProduct()

    {

        // Validate input fields
        $this->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|max:2048', // 2MB Max
        ]);

        $path = $this->image->store('products', 'public');

        Product::create([

            'title' => $this->title,

            'category_id' => $this->category_id,

            'description' => $this->description,

            'price' => $this->price,

            'image' => $path,

        ]);

        session()->flash('message', 'Product added successfully!');
        
        // Reset form fields
        $this->reset(['title', 'description', 'price', 'image', 'category_id']);

    }

    

    public function render()

    {

        return view('livewire.add-product-component')->layout('components.layouts.admin');

    }
}
