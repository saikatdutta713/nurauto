@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Roles Management</h4>
            <p class="text-muted mb-0 small">Manage user roles and system access permissions.</p>
        </div>
        <button class="btn btn-dark px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addRoleModal">
            <i class="fas fa-plus me-2"></i>Add Role
        </button>
    </div>

    {{-- Roles Table --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-2 p-md-4">
           <div class="table-responsive overflow-visible">
                <table id="rolesTable" class="table table-hover w-100 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">#</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created At</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Updated At</th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                            <th></th> 
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td class="ps-4 text-secondary text-sm font-weight-bold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 shadow-sm border-0" style="background-color: {{ $role->color ?? '#0d6efd' }}; color: #ffffff;">
                                    <span class="align-middle fw-normal text-uppercase letter-spacing-1">{{ $role->name }}</span>
                                </span>
                            </td>
                            <td class="text-secondary text-sm font-weight-medium">{{ $role->created_at->format('d M Y') }}</td>
                            <td class="text-secondary text-sm font-weight-medium">{{ $role->updated_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-3">
                                    <!-- Edit Button -->
                                    <a href="javascript:;" class="text-primary hover-scale" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role->id }}" title="Edit Role" style="transition: transform 0.2s;">
                                        <i class="fas fa-edit fs-6"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <a href="javascript:;" class="text-danger delete-role-btn hover-scale" data-id="{{ $role->id }}" title="Delete Role" style="transition: transform 0.2s;">
                                        <i class="fas fa-trash-alt fs-6"></i>
                                    </a>
                                </div>
                            </td>
                            <td></td>
                        </tr>

                        <!-- Edit Role Modal -->
                        <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <!-- Header -->
                                        <div class="modal-header border-bottom px-4 py-3 bg-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                                            <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                                                <i class="bi bi-pencil-square me-2"></i> Edit Role
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <!-- Body -->
                                        <div class="modal-body p-4 bg-white">
                                            
                                            <!-- Role Name & Color -->
                                            <div class="row mb-5">
                                                <div class="col-md-6 mb-3 mb-md-0">
                                                    <label class="form-label fw-bold text-muted small text-uppercase">Role Name</label>
                                                    <input type="text" name="name" class="form-control form-control-lg bg-light border-0" value="{{ $role->name }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold text-muted small text-uppercase">Role Color Tag</label>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <!-- Hidden input for form submission -->
                                                        <input type="hidden" name="color" id="roleColorInput{{ $role->id }}" value="{{ $role->color ?? '#0d6efd' }}">
                                                        
                                                        <!-- Predefined Colors -->
                                                        @php
                                                            $colors = ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#6b7280'];
                                                        @endphp
                                                        @foreach($colors as $c)
                                                            <div class="color-swatch rounded-circle cursor-pointer position-relative d-flex justify-content-center align-items-center" 
                                                                 style="width: 32px; height: 32px; background-color: {{ $c }}; min-width: 32px; transition: transform 0.2s;"
                                                                 onclick="selectColor('{{ $role->id }}', '{{ $c }}', this)">
                                                                 @if(strtolower($role->color ?? '#0d6efd') == strtolower($c))
                                                                    <i class="fas fa-check text-white fw-bold"></i>
                                                                 @endif
                                                            </div>
                                                        @endforeach
                                                        
                                                        <!-- Custom Picker Trigger -->
                                                        <div class="custom-picker-trigger position-relative ms-2 rounded-circle d-flex align-items-center justify-content-center" 
                                                             id="customPickerBtn{{ $role->id }}"
                                                             style="width: 32px; height: 32px; border: 2px dashed #94a3b8; cursor: pointer; background-color: {{ !in_array(strtolower($role->color ?? '#0d6efd'), $colors) ? ($role->color ?? '') : 'transparent' }};" 
                                                             onclick="document.getElementById('customColorPicker{{ $role->id }}').click()">
                                                            <i class="fas fa-pen small {{ !in_array(strtolower($role->color ?? '#0d6efd'), $colors) ? 'text-white' : 'text-muted' }}" style="font-size: 0.75rem;"></i>
                                                            <input type="color" 
                                                                   id="customColorPicker{{ $role->id }}"
                                                                   class="position-absolute opacity-0"
                                                                   value="{{ $role->color ?? '#0d6efd' }}"
                                                                   style="width: 100%; height: 100%; cursor: pointer;"
                                                                   onchange="selectColor('{{ $role->id }}', this.value, null)">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Permissions Header -->
                                            <div class="d-flex justify-content-between align-items-end mb-3">
                                                <h6 class="fw-bold text-muted small text-uppercase mb-0">PERMISSIONS</h6>
                                                <div class="d-flex gap-3">
                                                    <a href="javascript:void(0)" class="text-primary text-decoration-none small fw-bold" onclick="selectAllPermissions('{{ $role->id }}')">Select All</a>
                                                    <a href="javascript:void(0)" class="text-danger text-decoration-none small fw-bold" onclick="deselectAllPermissions('{{ $role->id }}')">Deselect All</a>
                                                </div>
                                            </div>
                                            
                                            <!-- Permissions List -->
                                            <div class="permissions-container" style="max-height: 50vh; overflow-y: auto;">
                                                @php
                                                    $groupIcons = [
                                                        'User' => 'fas fa-user',
                                                        'Dashboard' => 'fas fa-tachometer-alt',
                                                        'Broker' => 'fas fa-users',
                                                        'Lead' => 'fas fa-bolt',
                                                        'Followup' => 'fas fa-phone',
                                                        'Task' => 'fas fa-tasks',
                                                        'Role' => 'fas fa-user-shield',
                                                        'Dealer' => 'fas fa-handshake', 
                                                        'Booking' => 'fas fa-book-open',
                                                        'Vehicle' => 'fas fa-car',
                                                    ];
                                                @endphp
                                                @foreach($groupedPermissions as $group => $perms)
                                                    @php
                                                        $iconClass = 'fas fa-layer-group'; 
                                                        foreach ($groupIcons as $key => $val) {
                                                            if (stripos($group, $key) !== false) {
                                                                $iconClass = $val;
                                                                break;
                                                            }
                                                        }
                                                    @endphp
                                                    <div class="card border-0 mb-4 rounded-3 permission-group-card" style="background-color: #f8fafc; margin-bottom: 24px;">
                                                        <div class="card-body p-4">
                                                            <div class="d-flex align-items-center mb-4">
                                                                <i class="{{ $iconClass }} fs-5 me-3" style="color: #3b82f6;"></i>
                                                                <h6 class="fw-bold m-0 text-dark" style="font-size: 1.1rem;">{{ $group }}</h6>
                                                            </div>
                                                            
                                                            <div class="row g-3">
                                                                @foreach($perms as $permission)
                                                                    <div class="col-md-6">
                                                                        <div class="form-check d-flex align-items-center">
                                                                            <input class="form-check-input rounded-circle border-2 permission-checkbox-{{ $role->id }}" 
                                                                                   type="checkbox" 
                                                                                   name="permissions[]" 
                                                                                   value="{{ $permission->name }}" 
                                                                                   id="perm_edit_{{ $role->id }}_{{ $permission->id }}" 
                                                                                   @if($role->hasPermissionTo($permission->name)) checked @endif
                                                                                   style="width: 1.5em; height: 1.5em; cursor: pointer; flex-shrink: 0; margin-top: 0;">
                                                                            <label class="form-check-label text-secondary fw-normal ms-3" for="perm_edit_{{ $role->id }}_{{ $permission->id }}" style="cursor: pointer; font-size: 0.95rem;">
                                                                                {{ ucfirst(str_replace('-', ' ', $permission->name)) }}
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>

                                        <!-- Footer -->
                                        <div class="modal-footer border-top-0 px-4 py-3 bg-white" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                                            <button type="button" class="btn btn-outline-secondary px-4 fw-semibold py-2 rounded-3" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-dark px-4 fw-bold py-2 rounded-3 text-white">Save Changes <i class="bi bi-check-lg ms-1"></i></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No roles available.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title fw-bold" id="addRoleLabel">Add New Role</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Role Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter role name" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label fw-semibold">Role Color</label>
            <input type="color" name="color" class="form-control form-control-color" style="width: 100px;" value="#0d6efd" title="Choose your color">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Guard Name</label>
            <input type="text" name="guard_name" class="form-control" value="web" readonly>
          </div>

          <div class="mb-3">
              <label class="form-label fw-semibold mb-2">Assign Permissions (Sidebar Access)</label>
              <div class="border rounded p-3 bg-light" style="max-height: 400px; overflow-y: auto;">
                  @foreach($groupedPermissions as $group => $perms)
                      <div class="mb-2">
                          <h6 class="fw-bold border-bottom pb-1 text-primary sticky-top bg-light" style="top: 0; z-index: 1;">{{ $group }}</h6>
                          <div class="row g-2">
                              @foreach($perms as $permission)
                                  <div class="col-md-6">
                                      <div class="form-check">
                                          <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_add_{{ $permission->id }}">
                                          <label class="form-check-label" for="perm_add_{{ $permission->id }}">
                                              {{ ucfirst(str_replace('-', ' ', $permission->name)) }}
                                          </label>
                                      </div>
                                  </div>
                              @endforeach
                          </div>
                      </div>
                  @endforeach
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Role</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Conflict Modal -->
<div class="modal fade" id="deleteConflictModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Delete Role Warning</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            This role has <span id="deleteConflictCount" class="fw-bold"></span> user(s) assigned.
        </div>
        <p>You cannot delete this role until you decide what to do with the assigned users.</p>
        
        <div class="mb-3">
            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="delete_action" id="actionTransfer" value="transfer" checked>
                <label class="form-check-label fw-semibold" for="actionTransfer">
                    Transfer users to another role
                </label>
            </div>
            <select class="form-select ms-4" id="transferRoleSelect" style="width: 90%;">
                <!-- populated via JS -->
            </select>
        </div>
        
        <div class="form-check">
             <input class="form-check-input" type="radio" name="delete_action" id="actionDelete" value="delete_users">
             <label class="form-check-label fw-semibold text-danger" for="actionDelete">
                 Delete all attached users
             </label>
             <div class="form-text text-danger ms-2">Warning: This will permanently delete the users accounts.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmConflictDeleteBtn">Confirm & Delete</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {

        // Custom Role Logic (Color Selection & Select All)
        window.selectColor = function(roleId, color, element) {
            // Update hidden input
            $('#roleColorInput' + roleId).val(color);
            
            // Visual Update
            let modal = $('#editRoleModal' + roleId);
            modal.find('.color-swatch').empty(); // Remove existing checks
            
            let customPickerBtn = $('#customPickerBtn' + roleId);
            let customPickerIcon = customPickerBtn.find('i');

            if (element) {
                // If clicked on swatch
                $(element).html('<i class="fas fa-check text-white fw-bold"></i>');
                
                // Reset custom picker style
                customPickerBtn.css('background-color', 'transparent');
                customPickerIcon.removeClass('text-white').addClass('text-muted');
            } else {
                // If custom color selected
                // Update custom picker btn background
                customPickerBtn.css('background-color', color);
                customPickerIcon.removeClass('text-muted').addClass('text-white');
            }
        };

        window.selectAllPermissions = function(roleId) {
            $('.permission-checkbox-' + roleId).prop('checked', true);
        };

        window.deselectAllPermissions = function(roleId) {
            $('.permission-checkbox-' + roleId).prop('checked', false);
        };


        $("#rolesTable").DataTable({
            responsive: {
                details: {
                    type: 'column',
                    target: -1,
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            return `<div class="ms-2 d-flex align-items-center">
                                <h5 class="m-0 fw-semibold">Role Details</h5>
                            </div>`;
                        }
                    }),
                    renderer: function(api, rowIdx, columns) {
                        let data = $.map(columns, function(col) {
                            if (col.columnIndex === 0) return ''; // skip ID
                            return `
                                <tr class="align-top">
                                    <td class="fw-semibold text-muted pb-2">${col.title}</td>
                                    <td class="text-dark pb-2">${col.data}</td>
                                </tr>
                            `;
                        }).join('');
                        return data ?
                            $('<div class="table-responsive p-2">')
                                .append('<table class="table table-sm table-borderless align-middle mb-0"><tbody>' + data + '</tbody></table>')
                            : false;
                    }
                }
            },
            columnDefs: [
                { className: 'dtr-control text-end', orderable: false, targets: -1, responsivePriority: 1 },
                { width: "6%", targets: 0, responsivePriority: 1 },
                { width: "20%", targets: 1, responsivePriority: 2 },
                { width: "20%", targets: 2, responsivePriority: 10 },
                { width: "20%", targets: 3, responsivePriority: 11 },
                { width: "20%", targets: 4, responsivePriority: 12 }, // Actions hidden on mobile
                { width: "5%", targets: 5, responsivePriority: 1 }
            ],
            dom: '<"dt-top px-2 d-flex flex-wrap justify-content-between align-items-center"<"dt-length"l><"dt-search"f>>t<"dt-bottom pt-2 pe-2"p>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search roles...",
                lengthMenu: "_MENU_",
                zeroRecords: "No matching roles found",
                emptyTable: "No roles available",
                paginate: { previous: "‹", next: "›" }
            },
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });



        // Delete Role Handler
        $(document).on('click', '.delete-role-btn', function() {
            let roleId = $(this).data('id');
            
            // Check users
            $.get(`/roles/${roleId}/check-users`)
                .done(function(data) {
                    if (data.count > 0) {
                        $('#deleteConflictCount').text(data.count);
                        let options = '<option value="">Select Role to Transfer To</option>';
                        data.other_roles.forEach(role => {
                            options += `<option value="${role.id}">${role.name}</option>`;
                        });
                        $('#transferRoleSelect').html(options);
                        
                        // Set role ID to modal confirm button
                        $('#confirmConflictDeleteBtn').data('id', roleId);
                        
                        // Default state
                         $('#actionTransfer').prop('checked', true);
                         $('#transferRoleSelect').prop('disabled', false).show();
                        
                        new bootstrap.Modal(document.getElementById('deleteConflictModal')).show();
                    } else {
                        if (confirm('Are you sure you want to delete this role?')) {
                            submitDeleteRole(roleId);
                        }
                    }
                })
                .fail(function() {
                    alert('Error checking role users.');
                });
        });

        // Toggle dropdown in modal
        $('input[name="delete_action"]').change(function() {
            if ($('#actionTransfer').is(':checked')) {
                $('#transferRoleSelect').prop('disabled', false).slideDown();
            } else {
                $('#transferRoleSelect').prop('disabled', true).slideUp();
            }
        });

        // Confirm Conflict Delete
        $('#confirmConflictDeleteBtn').click(function() {
            let roleId = $(this).data('id');
            let action = $('input[name="delete_action"]:checked').val();
            let transferTo = $('#transferRoleSelect').val();
            
            if (action === 'transfer' && !transferTo) {
                alert('Please select a role to transfer users to.');
                return;
            }
            
            submitDeleteRole(roleId, {
                action: action,
                transfer_to: transferTo
            });
        });

        function submitDeleteRole(roleId, params = {}) {
            let form = $('<form action="/roles/' + roleId + '" method="POST">');
            form.append('<input type="hidden" name="_token" value="{{ csrf_token() }}">');
            form.append('<input type="hidden" name="_method" value="DELETE">');
            
            for (const [key, value] of Object.entries(params)) {
                form.append($('<input>').attr({
                    type: 'hidden',
                    name: key,
                    value: value
                }));
            }
            
            $('body').append(form);
            form.submit();
        }

        // remove modal from DOM after closing
        $(document).on('hidden.bs.modal', '.dtr-bs-modal', function() {
            $(this).remove();
        });
    });
</script>
@endpush
