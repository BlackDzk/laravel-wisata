@extends('layouts.app')

@section('title', 'Users')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Users</h1>
                <div class="section-header-button">
                    <a href="{{ route('users.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Users</a></div>
                    <div class="breadcrumb-item">All Users</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>

                <h2 class="section-title">Users</h2>
                <p class="section-lead">
                    You can manage all Users, such as editing, deleting and more.
                </p>

                @php
                    $sort = request()->get('sort', 'created_at');
                    $order = request()->get('order', 'desc');
                    $newOrder = $order === 'asc' ? 'desc' : 'asc';
                @endphp

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>All Users</h4>
                            </div>
                            <div class="card-body">

                                <!-- Search Form -->
                                <div class="float-right">
                                    <form method="GET" action="{{ route('users.index') }}" class="form-inline">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search" name="keyword"
                                                value="{{ request()->get('keyword') }}">
                                            <input type="hidden" name="sort" value="{{ $sort }}">
                                            <input type="hidden" name="order" value="{{ $order }}">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary mr-1" type="submit">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-sync-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>


                                <div class="clearfix mb-3"></div>

                                <div class="table-responsive">
                                    <table class="table-striped table">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <a
                                                        href="{{ route('users.index', array_merge(request()->query(), ['sort' => 'name', 'order' => $sort === 'name' ? $newOrder : 'asc'])) }}">
                                                        Name
                                                        @if ($sort === 'name')
                                                            <i
                                                                class="fas fa-sort-{{ $order === 'asc' ? 'up' : 'down' }}"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th>
                                                    <a
                                                        href="{{ route('users.index', array_merge(request()->query(), ['sort' => 'email', 'order' => $sort === 'email' ? $newOrder : 'asc'])) }}">
                                                        Email
                                                        @if ($sort === 'email')
                                                            <i
                                                                class="fas fa-sort-{{ $order === 'asc' ? 'up' : 'down' }}"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th>
                                                    <a
                                                        href="{{ route('users.index', array_merge(request()->query(), ['sort' => 'phone', 'order' => $sort === 'phone' ? $newOrder : 'asc'])) }}">
                                                        Phone
                                                        @if ($sort === 'phone')
                                                            <i
                                                                class="fas fa-sort-{{ $order === 'asc' ? 'up' : 'down' }}"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th>
                                                    <a
                                                        href="{{ route('users.index', array_merge(request()->query(), ['sort' => 'role', 'order' => $sort === 'role' ? $newOrder : 'asc'])) }}">
                                                        Position
                                                        @if ($sort === 'role')
                                                            <i
                                                                class="fas fa-sort-{{ $order === 'asc' ? 'up' : 'down' }}"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th>
                                                    <a
                                                        href="{{ route('users.index', array_merge(request()->query(), ['sort' => 'created_at', 'order' => $sort === 'created_at' ? $newOrder : 'asc'])) }}">
                                                        Created At
                                                        @if ($sort === 'created_at')
                                                            <i
                                                                class="fas fa-sort-{{ $order === 'asc' ? 'up' : 'down' }}"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($users as $user)
                                                <tr>
                                                    <td>{{ $user->name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->phone }}</td>
                                                    <td>{{ $user->role }}</td>
                                                    {{-- <td>{{ $user->created_at->format('Y-m-d H:i') }}</td> --}}
                                                    <td>{{ $user->created_at }}</td>
                                                    <td>
                                                        <div class="d-flex justify-content-center">
                                                            <a href="{{ route('users.edit', $user->id) }}"
                                                                class="btn btn-sm btn-info btn-icon">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>

                                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                                method="POST" class="ml-2">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button
                                                                    class="btn btn-sm btn-danger btn-icon confirm-delete">
                                                                    <i class="fas fa-times"></i> Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No users found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="float-right mt-3">
                                    {{ $users->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
    <script src="{{ asset('js/page/features-posts.js') }}"></script>
@endpush
