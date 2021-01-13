<table class="table table-bordered table-striped table-thead-bordered table-align-middle card-table">
    <tr>
        <th>Title</th>
        <td>{{ isset($role->title) ? $role->title : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Permissions</th>
        <td>
            @foreach($role->permissions as $id => $permissions)
                <span class="badge badge-warning mr-1 mb-1">{{ isset($permissions->title) ? $permissions->title : 'N/A' }}</span>
            @endforeach
        </td>
    </tr>
</table>