@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">General Configuration</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name"
                            value="{{ $settings['site_name'] ?? config('app.name') }}">
                    </div>

                    <div class="mb-3">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email"
                            value="{{ $settings['contact_email'] ?? '' }}">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="hidden" name="registration_open" value="0">
                        <input type="checkbox" class="form-check-input" id="registration_open" name="registration_open"
                            value="1" {{ ($settings['registration_open'] ?? '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="registration_open">Allow User Registration</label>
                    </div>

                    <div class="mb-3">
                        <label for="maintenance_mode" class="form-label">Maintenance Mode Message (Leave empty to
                            disable)</label>
                        <textarea class="form-control" id="maintenance_mode" name="maintenance_mode"
                            rows="3">{{ $settings['maintenance_mode'] ?? '' }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
@endsection