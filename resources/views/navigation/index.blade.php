@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>All Navigation Items</h3>
                    <a href="{{ route('navigation.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Label</th>
                                <th>Page</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($navigationItems as $item)
                            <tr>
                                <td>{{ $item->label }}</td>
                                <td>{{ $item->page ? $item->page->title : 'N/A' }}</td>
                                <td>{{ $item->order }}</td>
                                <td>
                                    <a href="{{ route('navigation.edit', $item) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('navigation.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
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
@endsection