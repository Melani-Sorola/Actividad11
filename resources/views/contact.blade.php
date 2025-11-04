@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1>Contact Us</h1>
    <p>If you would like to get in touch, you can reach us using the following information:</p>

    <ul>
        <li><strong>Address:</strong> Av. Benito Juárez #2500, Guadalupe, Nuevo León, México</li>
        <li><strong>Phone:</strong> +52 (81) 1234 5678</li>
        <li><strong>Email:</strong> contact@menusproject.mx</li>
        <li><strong>Schedule:</strong> Monday to Friday, from 9:00 a.m. to 5:00 p.m.</li>
    </ul>

    <h3>Find us on the map:</h3>
    <iframe 
        src="https://www.google.com/maps?q=Guadalupe,+Nuevo+Le%C3%B3n,+M%C3%A9xico&output=embed"
        width="100%" height="300" style="border:0; border-radius:8px;"
        allowfullscreen="" loading="lazy">
    </iframe>

    <p style="margin-top: 15px;">We are located in Guadalupe, Nuevo León — feel free to contact us for any questions or suggestions.</p>
@endsection
