<table class="table table-bordered table-striped table-thead-bordered table-align-middle card-table">
    <tr>
        <th>Code</th>
        <td>{{ isset($user->detail_users->code) ? $user->detail_users->code : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Name</th>
        <td>{{ isset($user->name) ? $user->name : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ isset($user->email) ? $user->email : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Mobile Phone</th>
        <td>{{ isset($user->detail_users->mobile_phone) ? $user->detail_users->mobile_phone : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Roles</th>
        <td>
            @foreach($user->roles as $id => $roles)
                <span class="badge badge-warning mr-1 mb-1">{{ isset($roles->title) ? $roles->title : 'N/A' }}</span>
            @endforeach
        </td>
    </tr>
    <tr>
        <th>Information</th>
        <td>{{ isset($user->detail_users->information) ? $user->detail_users->information : 'N/A' }}</td>
    </tr>
</table>