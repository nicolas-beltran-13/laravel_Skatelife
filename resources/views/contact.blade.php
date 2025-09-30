@extends('layouts.app')

@section('title', 'Contacto - SkateLife')

@section('content')
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Contáctanos</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="{{ route('home') }}">Inicio</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Contacto</p>
        </div>
    </div>
</div>
<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Ponte en Contacto con Nosotros</span></h2>
    </div>
    <div class="row px-xl-5">
        <div class="col-lg-7 mb-5">
            <div class="contact-form">
                <div id="success"></div>
                <form action="{{ route('contact.store') }}" method="POST" id="contactForm" novalidate>
                    @csrf
                    <div class="control-group">
                        <input type="text" class="form-control" id="name" name="name" placeholder="Tu Nombre"
                            required data-validation-required-message="Por favor, ingresa tu nombre" value="{{ old('name') }}" />
                        @error('name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="control-group mt-3">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Tu Correo Electrónico"
                            required data-validation-required-message="Por favor, ingresa tu correo electrónico" value="{{ old('email') }}" />
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="control-group mt-3">
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Asunto"
                            required data-validation-required-message="Por favor, ingresa un asunto" value="{{ old('subject') }}" />
                        @error('subject')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="control-group mt-3">
                        <textarea class="form-control" rows="6" id="message" name="message" placeholder="Tu Mensaje"
                            required data-validation-required-message="Por favor, ingresa tu mensaje">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary py-2 px-4" type="submit" id="sendMessageButton">Enviar Mensaje</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-5 mb-5">
            <h5 class="font-weight-semi-bold mb-3">Ponte en Contacto</h5>
            <p>¿Tienes preguntas sobre nuestras tablas, ruedas o accesorios? ¿Necesitas ayuda con un pedido o un consejo sobre skate? ¡No dudes en contactarnos! Estamos aquí para ayudarte a rodar.</p>
            <div class="d-flex flex-column mb-3">
                <h5 class="font-weight-semi-bold mb-3">Nuestra Tienda (Skate Shop)</h5>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>Carrera 119A #17-13, Funza, Cundinamarca, Colombia</p>
                <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>info@yourskateshop.com</p>
                <p class="mb-2"><i class="fa fa-phone-alt text-primary mr-3"></i>+57 3XX XXX XXXX (Ejemplo)</p>
            </div>
        </div>
    </div>
</div>
@endsection
