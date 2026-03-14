<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;

class BlogManager extends Component
{
    public $blogs;
    public $title;
    public $body;
    public $blogId;
    public $isEdit = false;
    public $deleteId = null;

    protected $rules = [
        'title' => 'required|min:3',
        'body'  => 'required|min:5',
    ];

    public function mount()
    {
        $this->loadBlogs();
    }

    public function loadBlogs()
    {
        $this->blogs = Blog::get();
    }

    public function save()
    {
        $this->validate();

        Blog::create([
            'title' => $this->title,
            'body'  => $this->body,
        ]);

        $this->resetForm();
        session()->flash('success', 'Blog added successfully!');
        $this->loadBlogs();
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);

        $this->blogId = $blog->id;
        $this->title  = $blog->title;
        $this->body   = $blog->body;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        Blog::where('id', $this->blogId)->update([
            'title' => $this->title,
            'body'  => $this->body,
        ]);

        $this->resetForm();
        session()->flash('success', 'Blog updated successfully!');
        $this->loadBlogs();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete($id)
    {
        Blog::findOrFail($id)->delete();

        $this->deleteId = null;
        session()->flash('success', 'Blog deleted successfully!');
        $this->loadBlogs();
    }

    // ✅ MUST be public
    public function resetForm()
    {
        $this->title = '';
        $this->body = '';
        $this->blogId = null;
        $this->isEdit = false;
        $this->deleteId = null;
    }

    public function render()
    {
        return view('livewire.blog-manager');
    }
}
