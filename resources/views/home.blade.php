@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Welcome to the Menus Project</h1>
    <p>This website was created as part of Activity 11 to practice the use of Blade templates in Laravel.</p>

    <p>The main goal of this project is to show how different views can inherit from a main layout, 
    reusing elements like the menu and footer to keep a clean and modular structure.</p>

    <p>Use the navigation bar above to explore the sections: 
    <strong>Home</strong>, <strong>Photos</strong>, and <strong>Contact</strong>.</p>
@endsection
