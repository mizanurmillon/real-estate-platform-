@extends('backend.app')
@section('title', 'Edit Our Offices')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Edit Our Offices </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Edit Office</h1>
                        <form action="{{ route('admin.our_offices.update', $office->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mt-4">
                                <label for="name" class="form-label">Office Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter The Service Name" value="{{ old('name') ?? $office->name }}">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" name="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter The Service email" value="{{ old('email') ?? $office->email }}">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-md-6">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" name="phone" id="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="Enter The Service phone" value="{{ old('phone') ?? $office->phone }}">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="mt-4 col-md-6">
                                    <label for="country_id" class="form-label">Country</label>
                                    <select name="country_id" id="country_id"
                                        class="form-control @error('country_id') is-invalid @enderror">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                @if ($country->id == $office->country_id) selected @endif>
                                                {{ $country->country_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('country_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-md-6">
                                    <label for="city_id" class="form-label">City</label>
                                    <select name="city_id" id="city_id"
                                        class="form-control @error('city_id') is-invalid @enderror">

                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}"
                                                @if ($city->id == $office->city_id) selected @endif>
                                                {{ $city->city_name }}</option>
                                        @endforeach

                                    </select>
                                    @error('city_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mt-4">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" name="address" id="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter The Service Address"
                                    value="{{ old('address') ?? $office->address }}">
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Enter The Office Details" rows="5">{{ old('description') ?? $office->description }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="image" class="form-label">Office Image</label>
                                <input type="file" name="image" id="image"
                                    class="dropify form-control @error('image') is-invalid @enderror"
                                    placeholder="Enter image"
                                    data-default-file="{{ asset(old('image') ?? ($office->image ?? 'backend/images/placeholder/image_placeholder.png')) }}">
                                @error('image')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.our_offices.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        //ajax request send for collect subcategory
        $('#country_id').change(function() {
            let id = $(this).val();
            if (id) {
                $.ajax({
                    url: "{{ url('/admin/get-cities') }}/" + encodeURIComponent(id),
                    type: 'GET',
                    success: function(data) {
                        $('select[name="city_id"]').empty().append(
                            '<option value="">Select City</option>');
                        $.each(data, function(key, city) {
                            $('select[name="city_id"]').append('<option value="' +
                                city.id + '">' + city.city_name + '</option>');
                        });
                    },
                    error: function(xhr) {
                        console.error("Error fetching countries:", xhr.responseText);
                    }
                });
            } else {
                $('select[name="city_id"]').empty().append('<option value="">Select City</option>');
            }
        });
    </script>
@endpush
