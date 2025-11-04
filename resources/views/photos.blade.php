@extends('layouts.app')

@section('title', 'Photos')

@section('content')
    <h1>Photo Gallery</h1>
    <p>In this section you can find some example images to simulate a small photo gallery.</p>

    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <img src="https://picsum.photos/seed/1/200/150" alt="Sample photo 1" style="border-radius: 8px;">
        <img src="https://picsum.photos/seed/2/200/150" alt="Sample photo 2" style="border-radius: 8px;">
        <img src="https://picsum.photos/seed/3/200/150" alt="Sample photo 3" style="border-radius: 8px;">
        <img src="https://picsum.photos/seed/4/200/150" alt="Sample photo 4" style="border-radius: 8px;">
    </div>

    <p style="margin-top: 15px;">These images were randomly generated using <a href="https://picsum.photos" target="_blank">Picsum Photos</a> as an example resource.</p>
@endsection
