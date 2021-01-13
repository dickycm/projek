<table class="table table-bordered table-striped table-thead-bordered table-align-middle card-table">
    <tr>
        <th>Point</th>
        <td>{{ isset($content_point->point) ? $content_point->point : 'N/A' }}</td>
    </tr>
    <tr>
        <th>Information</th>
        <td>{{ isset($content_point->information) ? $content_point->information : 'N/A' }}</td>
    </tr>
</table>