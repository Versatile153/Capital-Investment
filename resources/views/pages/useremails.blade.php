@extends('layouts.app2')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

                              
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Main Card -->
    <div class="card shadow-lg border-0 rounded-4 my-5">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0">Email Communication Center</h5>
        </div>
        <div class="card-body">
            <p class="mb-4 text-center text-muted">Easily send emails to specific groups with just a click.</p>

            <!-- Email Options -->
            <div class="p-4 rounded-4 shadow-lg" style="background: linear-gradient(135deg, #007BFF, #6610f2);">
    <h4 class="text-center text-white mb-4 fw-bold">Email Actions</h4>
    <div class="row g-4">
        <div class="col-md-6">
            <button type="button" class="btn btn-light w-100 d-flex align-items-center justify-content-center py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#emailToAllModal">
                <i class="bi bi-people-fill me-2" style="color: #007BFF;"></i> 
                <span style="color: #333;">Send Email to All Users</span>
            </button>
        </div>
        <div class="col-md-6">
            <button type="button" class="btn btn-light w-100 d-flex align-items-center justify-content-center py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#emailToPendingModal">
                <i class="bi bi-hourglass-split me-2" style="color: #28a745;"></i> 
                <span style="color: #333;">Send Email to Pending Users</span>
            </button>
        </div>
        <div class="col-md-6">
            <button type="button" class="btn btn-light w-100 d-flex align-items-center justify-content-center py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#emailToContactsModal">
                <i class="bi bi-envelope-paper-fill me-2" style="color: #ffc107;"></i> 
                <span style="color: #333;">Send Email to Contacts</span>
            </button>
        </div>
        <div class="col-md-6">
            <button type="button" class="btn btn-light w-100 d-flex align-items-center justify-content-center py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#emailToSubscribersModal">
                <i class="bi bi-person-lines-fill me-2" style="color: #17a2b8;"></i> 
                <span style="color: #333;">Send Email to Subscribers</span>
            </button>
        </div>
    </div>
</div>

        </div>
    </div>
</div>

            <!-- Modal for Sending Email to All Users -->
            <div class="modal fade" id="emailToAllModal" tabindex="-1" aria-labelledby="emailToAllModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="emailToAllModalLabel">Send Email to All Users</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.custom.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Users with Pending Deposits -->
            <div class="modal fade" id="emailToPendingModal" tabindex="-1" aria-labelledby="emailToPendingModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="emailToPendingModalLabel">Send Email to Users with Pending Deposits</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.email.to.pending.deposits') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-success w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Contacts -->
            <div class="modal fade" id="emailToContactsModal" tabindex="-1" aria-labelledby="emailToContactsModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="emailToContactsModalLabel">Send Email to Contacts</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.contact.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-warning w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Subscribers -->
            <div class="modal fade" id="emailToSubscribersModal" tabindex="-1" aria-labelledby="emailToSubscribersModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="emailToSubscribersModalLabel">Send Email to Subscribers</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.sub.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-info w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



            <!-- Modal for Sending Email to All Users -->
            <div class="modal fade" id="emailToAllModal" tabindex="-1" aria-labelledby="emailToAllModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="emailToAllModalLabel">Send Email to All Users</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.custom.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Users with Pending Deposits -->
            <div class="modal fade" id="emailToPendingModal" tabindex="-1" aria-labelledby="emailToPendingModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="emailToPendingModalLabel">Send Email to Users with Pending Deposits</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.email.to.pending.deposits') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-success w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Contacts -->
            <div class="modal fade" id="emailToContactsModal" tabindex="-1" aria-labelledby="emailToContactsModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="emailToContactsModalLabel">Send Email to Contacts</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.contact.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-warning w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for Sending Email to Subscribers -->
            <div class="modal fade" id="emailToSubscribersModal" tabindex="-1" aria-labelledby="emailToSubscribersModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="emailToSubscribersModalLabel">Send Email to Subscribers</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('send.sub.email') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="subject" class="form-label">Email Subject:</label>
                                    <input type="text" name="subject" class="form-control" id="subject" required placeholder="Enter the email subject">
                                    @error('subject')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="body" class="form-label">Email Body:</label>
                                    <textarea name="body" class="form-control" id="body" rows="6" required placeholder="Enter the email content"></textarea>
                                    @error('body')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-info w-100 mt-3">Send Email</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="container">
        <h1>Contacts</h1>
        @if ($contacts->isEmpty())
            <p>No contacts found.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                          <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>{{ $contact->message }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
