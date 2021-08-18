<!-- ========== MODAL LOG ========== -->
<div class="modal fade" id="modal-log">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-history nav-icon"></i> Log</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- general form elements -->
                <div class="card-header">
                    <ul class="nav nav-tabs">
                        <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary tab-log active"
                                id="tab-pending" href="#pending">Pending</a></li>
                        <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary tab-log"
                                id="tab-approved" href="#diterima">Approved</a></li>
                        <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary tab-log"
                                id="tab-rejected" href="#ditolak">Rejected</a></li>
                    </ul>
                </div>
                <div class="card card-body">
                    <input type="hidden" id="id-artikel" value="">

                    <div class="tab-content">
                        <div id="pending" class="tab-pane fade in active show">
                            <h1><span class="badge badge-secondary">Pending</span></h1>
                            <table class="table" id="dtable-pending" width="100%">
                                <thead>
                                    <tr>
                                        <th>Domain</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div id="diterima" class="tab-pane fade">
                            <h1><span class="badge badge-success">Approved</span></h1>
                            <table class="table" id="dtable-approved" width="100%">
                                <thead>
                                    <tr>
                                        <th>Domain</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div id="ditolak" class="tab-pane fade">
                            <h1><span class="badge badge-danger">Rejected</span></h1>
                            <table class="table" id="dtable-rejected" width="100%">
                                <thead>
                                    <tr>
                                        <th>Domain</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <!-- /.card -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL LOG========== -->
