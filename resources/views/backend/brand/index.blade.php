@extends('backend.components.app')

@section('content')
<div class="home-top-container">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h2 class="mb-0">All Brand</h2>
                    <a href="#" class="btn btn-primary">Add New Brand</a>
                </div>
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead class="table-active">
                                <tr>
                                <th scope="col">#</th>
                                <th scope="col">Brand Name</th>
                                <th scope="col">Brand Logo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Leptop</td>
                                    <td>Otto</td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Apple</td>
                                    <td>Thornton</td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>Iphone</td>
                                    <td>Doe</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><!-- End .col-lg-9 -->

            <div class="col-lg-3 order-lg-first">
                @include('backend.components.sidebar')
            </div><!-- End .col-lg-3 -->
        </div><!-- End .row -->
    </div><!-- End .container -->
</div><!-- End .home-top-container -->

@endsection