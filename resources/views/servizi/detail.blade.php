<x-layout>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid ">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent ">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 ">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{route('home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('chi-siamo')}}">Chi Siamo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('servizi')}}">Servizi</a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>

    <header>
        <h1 class=" text-danger display-3 fw-bold mt-2 text-center">
            Dettaglio
        </h1>
    </header>

    <div class="container">
        <div class="row justify-content-center align-items-center d-flex">
            <div class="col-12 text-white fs-3">
                <ul>
                    <li>{{$product['name']}}</li>
                    <li>{{$product['type']}}</li>
                    <li>{{$product['price']}}</li>
                </ul>
            </div>
        </div>
    </div>
</x-layout>