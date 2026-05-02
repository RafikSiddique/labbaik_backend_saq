@extends('layouts.admin')

@section('title', 'Competitions')
@section('subtitle', 'Manage competition setup')

@section('content')
    <div class="page-head">
        <h1>Competitions</h1>
        <a class="btn" href="{{ route('admin.competitions.create') }}">Add Competition</a>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Schedule</th>
                    <th>Goals</th>
                    <th>Users</th>
                    <th>Total Zikar</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($competitions as $competition)
                    <tr>
                        <td>
                            <strong>{{ $competition->name }}</strong>
                            <div class="muted">{{ $competition->title }}</div>
                        </td>
                        <td>{{ ucfirst($competition->type) }}</td>
                        <td>
                            {{ $competition->start_date?->format('M d, Y') }} - {{ $competition->end_date?->format('M d, Y') }}
                            <div class="muted">Join by {{ $competition->last_day_of_join?->format('M d, Y') }}</div>
                        </td>
                        <td>
                            Daily {{ $competition->daily_goal }}
                            <div class="muted">Total {{ $competition->total_goal }}</div>
                        </td>
                        <td>{{ $competition->users_count }}</td>
                        <td>{{ (int) ($competition->zikar_entries_sum_count ?? 0) }}</td>
                        <td>{{ $competition->is_enabled ? 'Enabled' : 'Disabled' }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.competitions.edit', $competition) }}">Edit</a>
                                <form method="post" action="{{ route('admin.competitions.destroy', $competition) }}" onsubmit="return confirm('Delete this competition?')">
                                    @csrf
                                    @method('delete')
                                    <button class="btn danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="muted">No competitions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $competitions->links() }}</div>
    </div>
@endsection
