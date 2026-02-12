@extends('layouts.admin-layout')

@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="cil-check-circle fs-4 me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">User Management</h5>
                        <small class="text-muted">Manage all organization users from here.</small>
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill px-3" data-coreui-toggle="modal" data-coreui-target="#addUserModal">
                        <i class="cil-user-follow me-1"></i> Add User
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr class="border-bottom-0">
                                    <td class="ps-4 text-muted small">#{{ $user->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-md me-2">
                                                <div class="avatar-title rounded-circle bg-soft-primary text-primary fw-bold">
                                                    {{ strtoupper(substr($user->first_name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $user->first_name }} {{ $user->last_name }}</div>
                                                <small class="text-muted">{{ $user->gender }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->user_type == 1)
                                            <span class="badge bg-soft-danger text-danger rounded-pill px-3">Admin</span>
                                        @elseif($user->user_type == 2)
                                            <span class="badge bg-soft-info text-info rounded-pill px-3">HR</span>
                                        @else
                                            <span class="badge bg-soft-success text-success rounded-pill px-3">Employee</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-success rounded-pill d-inline-flex align-items-center px-2 py-1">
                                            <span class="bg-white rounded-circle me-1" style="width: 4px; height: 4px;"></span> Active
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-info border-0 rounded-circle me-1 edit-user-btn" 
                                                data-user="{{ json_encode($user) }}"
                                                data-url="{{ route('admin.users.update', $user->id) }}"
                                                title="Edit">
                                                <i class="cil-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger border-0 rounded-circle" title="Delete">
                                                    <i class="cil-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="first_name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-3" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="user_type" class="form-select rounded-3" required>
                                <option value="3">Employee</option>
                                <option value="2">HR</option>
                                <option value="1">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-select rounded-3" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-coreui-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control rounded-3" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" id="edit_email" class="form-control rounded-3" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Password (Leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control rounded-3">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="user_type" id="edit_user_type" class="form-select rounded-3" required>
                                <option value="3">Employee</option>
                                <option value="2">HR</option>
                                <option value="1">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" id="edit_gender" class="form-select rounded-3" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-coreui-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-soft-primary { background-color: rgba(50, 31, 219, 0.1) !important; }
    .bg-soft-danger { background-color: rgba(229, 83, 83, 0.1) !important; }
    .bg-soft-info { background-color: rgba(51, 153, 255, 0.1) !important; }
    .bg-soft-success { background-color: rgba(46, 184, 92, 0.1) !important; }
    .bg-soft-warning { background-color: rgba(249, 177, 21, 0.1) !important; }
    
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
    }
    
    .avatar-md {
        width: 38px;
        height: 38px;
    }
    
    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        font-size: 0.875rem;
    }
    
    .card {
        border-radius: 12px;
    }
    
    .btn-outline-info:hover, .btn-outline-danger:hover {
        background-color: transparent !important;
        transform: scale(1.1);
    }
    
    .btn-outline-info { color: #3399ff; }
    .btn-outline-danger { color: #e55353; }

    .modal-content {
        border-radius: 15px;
    }
    .modal-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #321fdb;
        box-shadow: 0 0 0 0.2rem rgba(50, 31, 219, 0.1);
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.edit-user-btn');
        const editModal = new coreui.Modal(document.getElementById('editUserModal'));
        const editForm = document.getElementById('editUserForm');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const user = JSON.parse(this.getAttribute('data-user'));
                const url = this.getAttribute('data-url');

                // Populate values
                document.getElementById('edit_first_name').value = user.first_name;
                document.getElementById('edit_last_name').value = user.last_name;
                document.getElementById('edit_email').value = user.email;
                document.getElementById('edit_user_type').value = user.user_type;
                document.getElementById('edit_gender').value = user.gender;

                // Set form action
                editForm.action = url;

                // Show modal
                editModal.show();
            });
        });
    });
</script>
@endsection
