<x-layout>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{route('home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('chi-siamo')}}">Chi siamo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('servizi')}}">Servizi</a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>
    <header class="container ">
        <div class="row vh-100 text-center align-items-center justify-content-center">
            <div class="col-12 col-md-6 ">
                <h1 class="text-danger">
                    Chi siamo
                </h1>

                <p class="text-white mt-5">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Reiciendis nisi culpa deserunt ducimus esse suscipit autem. Vero inventore, temporibus voluptatum velit, minima eos fuga minus repellat voluptatem error harum consequatur.</p>
            </div>
            <div class="col-12 col-md-6 bg-img ">
                
            </div>
        </div>
    </header>
</x-layout>