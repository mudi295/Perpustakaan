<style>
    .card{
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-body {
        flex-grow: 1;
        margin-top: auto;
        text-align: center;
    }

    .card-footer {
        margin-top: auto;
        text-align: center;
    }

</style>




<div class="container mt-3">
    <div class="row">
        @foreach ($data as $item)
            <div class="col-2 mt-3">
                <div class="card border-success shadow">
                    <img src="{{ asset($item->foto)}}" alt="" class="img-thumbnail">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <h5 class="card-title">{{ $item->judul }}</h5>
                    </div>
                    <div class="card-footer text-center mb-3">
                        <a href="{{route('detail',$item->id)}}" class="btn btn-primary d-block w-100">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>