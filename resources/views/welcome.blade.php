@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header">
                <strong>Welcome to {{ config('app.name') }}</strong>
            </div>
            <div class="card-body">
                <p class="text-body-secondary">
                    You have successfully integrated CoreUI into your Laravel application.
                </p>
                <div class="example">
                    <div class="tab-content rounded-bottom">
                        <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1000">
                            <h1 class="display-4">Let's get started</h1>
                            <p class="lead">Laravel has an incredibly rich ecosystem. We suggest starting with the documentation.</p>
                            <hr class="my-4">
                            <p>Explore the features and capabilities of your new application.</p>
                            <a class="btn btn-primary btn-lg" href="https://laravel.com/docs" target="_blank" role="button">Read Documentation</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
