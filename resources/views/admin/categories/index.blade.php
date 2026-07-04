@extends('layouts.app')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0 0 8px; font-size: 26px;">Category Master</h2>
        <p class="text-muted" style="margin: 0;">Manage available categories.</p>
    </div>

    <a href="{{ route('admin.categories.create') }}"
       style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
        Add Category
    </a>
</div>

@if(session('success'))
    <div class="card" style="margin-bottom: 16px; border-color: #14532d;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="card" style="margin-bottom: 16px; border-color: #7f1d1d;">
        {{ session('error') }}
    </div>
@endif

<div class="card" style="margin-bottom: 16px;">
    <form method="GET" action="{{ route('admin.categories.index') }}" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Search by category name..." value="{{ request('search') }}" style="flex: 1; min-width: 200px; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
        <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Search</button>
        <a href="{{ route('admin.categories.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Clear</a>
    </form>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                    <th style="padding: 12px;">Name</th>
                    <th style="padding: 12px;">Status</th>
                    <th style="padding: 12px;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr style="border-bottom: 1px solid #2B2B2B;">
                        <td style="padding: 12px;">{{ $category->name }}</td>

                        <td style="padding: 12px;">
                            <span style="
                                display:inline-block;
                                padding:4px 10px;
                                border-radius:999px;
                                background: {{ $category->active ? '#14532d' : '#7f1d1d' }};
                            ">
                                {{ $category->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td style="padding: 12px; display: flex; gap: 8px;">
                            <a href="{{ route('admin.categories.edit', $category) }}" style="color:#FFFFFF;">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="border:none; background:transparent; color:#FF7A7A; cursor:pointer;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding:16px; text-align:center;" class="text-muted">
                            No categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($categories, 'links'))
        <div style="margin-top: 16px;">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection