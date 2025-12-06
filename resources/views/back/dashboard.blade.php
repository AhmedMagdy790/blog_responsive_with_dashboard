@extends('layouts.admin')

@section('content')

    <div class="container">
        <div class="content-page">
            <div class="page-header card-box">
                <div class="page-header_right">
                    <h2 class="title">Dashboard</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">Home</a></li>
                        <li class="breadcrumb-item">Page</li>
                    </ul>
                </div>
                <div class="page-header_left"></div>
            </div>

            <div class="card-box">
                <form action="">
                    <div class="form-group">
                        <label class="label" for="">Lable</label>
                        <input type="text" placeholder="placeholder">
                    </div>

                        <div class="form-group">
                        <label class="label" for="">number</label>
                        <input type="number" placeholder="placeholder">
                    </div>

                        <div class="form-group">
                        <label class="label" for="">Lable</label>
                        <input type="file" placeholder="placeholder">
                    </div>

                    <div class="form-group">
                        <label class="label" for="">Lable</label>
                        <div class="custom-file">
                            <input type="file" placeholder="placeholder">
                            <label class="label-custom-file">Chose file</label>
                        </div>
                    </div>

                    <div class="form-group has-success">
                        <label class="label" for="">Lable</label>
                        <div class="content-input">
                            <input type="text" placeholder="placeholder">
                            <span class="data">success</span>
                        </div>
                        <div class="feedback-input">Success! You've done it. </div>
                    </div>

                        <div class="form-group has-warning">
                        <label class="label" for="">Lable</label>
                        <div class="content-input">
                            <input type="text" placeholder="placeholder">
                            <span class="data">warning</span>
                        </div>
                        <div class="feedback-input">Success! You've done it. </div>
                    </div>

                        <div class="form-group has-danger">
                        <label class="label" for="">Lable</label>
                        <div class="content-input">
                            <input type="text" placeholder="placeholder">
                            <span class="data">danger</span>
                        </div>
                        <div class="feedback-input">Success! You've done it. </div>
                    </div>

                        <div class="form-group">
                        <label class="label" for="">tags Input</label>
                        <div class="tags-input" data-name="skills">
                            <input type="text" placeholder="Enter Text">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
