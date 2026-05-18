@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">User Information</h6>
            <div>
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <a href="{{ route('user.edit', $user->uid) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-3">
            <!-- Basic Info -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <p class="mb-0 text-dark">{{ $user->name }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <p class="mb-0 text-dark">{{ $user->email }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">User ID</label>
                    <p class="mb-0 text-dark">{{ $user->uid }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <p class="mb-0 text-dark">
                        @forelse($user->roles as $role)
                        {{ ucfirst($role->name) }}
                        @empty
                        <span class="text-muted">No role assigned</span>
                        @endforelse
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <p class="mb-0 text-dark">{{ ucfirst($user->status) }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Created At</label>
                    <p class="mb-0 text-dark">{{ $user->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>

            <!-- Meta Info -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary border-bottom pb-2 mb-3">Additional Information</h6>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Phone</label>
                    <p class="mb-0 text-dark">{{ $user->getMeta('phone') ?? 'Not provided' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Pincode</label>
                    <p class="mb-0 text-dark">{{ $user->getMeta('pincode') ?? 'Not provided' }}</p>
                </div>

                @if($user->getMeta('avatar'))
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Profile Image</label>
                    <div>
                        <img src="{{ url('public/storage/' . $user->getMeta('avatar')) }}" alt="Avatar" class="img-thumbnail rounded" width="100">
                    </div>
                </div>
                @endif
            </div>

            <!-- All Meta Data -->
            @if($user->metas->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary border-bottom pb-2 mb-3">Other Information</h6>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle shadow-sm rounded">
                            <thead class="table-primary">
                                <tr>
                                    <th style="width: 35%;">Data</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->metas as $meta)
                                @php
                                $label = ucfirst(str_replace('_',' ', $meta->meta_key));
                                $value = $meta->meta_value;

                                if (in_array($meta->meta_key, ['avatar', 'lead_id'])) continue;
                                @endphp

                                @if ($meta->meta_key == 'broker_id')
                                @php $broker = \App\Models\Broker::where('uid', $value)->first(); @endphp
                                <tr>
                                    <td>Broker Name</td>
                                    <td>{{ $broker?->name ?? 'N/A' }}</td>
                                </tr>
                                @elseif ($meta->meta_key == 'financier_id')
                                @php $financier = \App\Models\User::where('id', $value)->first(); @endphp
                                <tr>
                                    <td>Financier Name</td>
                                    <td>{{ $financier?->name ?? 'N/A' }}</td>
                                </tr>
                                @elseif(in_array($meta->meta_key, ['Voters_Birth_Certificate', 'aadhar_card', 'pan_card', 'bank_details', 'challan', 'invoice', 'nominee_document']))
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td>
                                        <a href="{{ asset('public/storage/' . $value) }}" class="btn btn-sm btn-outline-success" download>
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </td>
                                </tr>
                                @elseif ($meta->meta_key == 'pincode' || $meta->meta_key == 'phone')
                                @continue

                                @else
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td>{{ $value }}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

