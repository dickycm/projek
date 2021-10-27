                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                   <!--  <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="15">Aplikasi</th>
                                    <th class="align-middle" rowspan="2">Total Klik</th> -->
                                </tr>
                               <!--  <tr>
                                    <th class="align-middle">SM</th>
                                    <th class="align-middle">Event</th>
                                    <th class="align-middle">JA</th>
                                    <th class="align-middle">Video</th>
                                    <th class="align-middle">MAU</th>
                                    <th class="align-middle">UL</th>
                                    <th class="align-middle">TO</th>
                                    <th class="align-middle">Try</th>
                                    <th class="align-middle">MA</th>
                                    <th class="align-middle">TB</th>
                                    <th class="align-middle">Biz</th>
                                    <th class="align-middle">Scoin</th>
                                    <th class="align-middle">Pit</th>
                                    <th class="align-middle">Kuis</th>
                                    <th class="align-middle">PPDB</th>
                                </tr>
                            </thead> -->
                            <?php foreach ($model as $key => $value) { ?>
                                <td>{{ $value->id }}</td>
                            <?php } ?>
                        </table>