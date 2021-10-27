            <?php if ($statusexport == 'aplikasi') { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="15">Aplikasi</th>
                                    <th class="align-middle" rowspan="2">Total Klik</th>
                                </tr>
                                <tr>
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
                            </thead>
                            <tbody>
                            <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td> {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->schoolmedia_count }} </td>
                                  <td>  {{ $valueccc->event_count }} </td>
                                  <td>  {{ $valueccc->ja_count }} </td>
                                  <td>  {{ $valueccc->video_count }} </td>
                                  <td>  {{ $valueccc->mau_count }} </td>
                                  <td>  {{ $valueccc->ujian_luring_count }} </td>
                                  <td>  {{ $valueccc->tes_online_count }} </td>
                                  <td>  {{ $valueccc->try_out_count }} </td>
                                  <td>  {{ $valueccc->materi_belajar_count }} </td>
                                  <td>  {{ $valueccc->tes_bakat_count }} </td>
                                  <td>  {{ $valueccc->biz_count }} </td>
                                  <td>  {{ $valueccc->scoin_count }} </td>
                                  <td>  {{ $valueccc->pitakon_count }} </td>
                                  <td>  {{ $valueccc->kuesioner_count }} </td>
                                  <td>  {{ $valueccc->ppdb_count }} </td>

                                  <td>
                                    {{ $valueccc->schoolmedia_count+$valueccc->event_count+$valueccc->ja_count+$valueccc->video_count+$valueccc->mau_count+$valueccc->ujian_luring_count+$valueccc->tes_online_count+$valueccc->try_out_count        +$valueccc->materi_belajar_count+$valueccc->tes_bakat_count+$valueccc->biz_count            +$valueccc->scoin_count+$valueccc->pitakon_count+$valueccc->kuesioner_count+$valueccc->ppdb_count}} 
                                </td>
                              </tr>
                                
                            <?php } ?>
                            </tbody>
                        </table>

                         <?php } ?>  
                <?php if ($statusexport == 'beranda') { ?>
                     <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="3">Berita</th>
                                <th class="align-middle" colspan="3">Galeri</th>
                                <th class="align-middle" colspan="3">Video</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                            </tr>
                        </thead>
                         <tbody>
                            <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td> {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->berita_count }} </td>
                                  <td>  {{ $valueccc->berita_komentar_count }} </td>
                                  <td>  {{ $valueccc->berita_view_count }} </td>
                                  <td>  {{ $valueccc->galeri_count }} </td>
                                  <td>  {{ $valueccc->galeri_komentar_count }} </td>
                                  <td>  {{ $valueccc->galeri_view_count }} </td>
                                  <td>  {{ $valueccc->video_count }} </td>
                                  <td>  {{ $valueccc->video_komentar_count }} </td>
                                  <td>  {{ $valueccc->video_view_count }} </td>
                                  

                                  <td>
                                    {{ $valueccc->berita_count+$valueccc->berita_komentar_count+$valueccc->berita_view_count  }} 
                                </td>
                                <td>
                                    {{ $valueccc->galeri_count+$valueccc->galeri_komentar_count+$valueccc->galeri_view_count }}
                                </td>
                                <td>
                                    {{ $valueccc->video_count+$valueccc->video_komentar_count+$valueccc->video_view_count  }}
                                </td>
                              </tr>
                                
                            <?php } ?>
                            </tbody>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'data') { ?>
                     <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="2">Sarpras</th>
                                <th class="align-middle" colspan="3">Guru</th>
                                <th class="align-middle" colspan="3">Siswa</th>
                                <th class="align-middle" colspan="2">Lainnya</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th tdclass="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                            </tr>
                        </thead>
                         <tbody>
                            <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td> {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->sarpras_count }} </td>
                                  <td>  {{ $valueccc->sarpras_view_count }} </td>
                                  <td>  {{ $valueccc->guru_klik_count }} </td>
                                  <td>  {{ $valueccc->guru_view_count }} </td>
                                  <td>  {{ $valueccc->siswa_klik_count }} </td>
                                  <td>  {{ $valueccc->siswa_view_count }} </td>
                                  <td>  {{ $valueccc->lainnya_klik_count }} </td>
                                  <td>  {{ $valueccc->lainnya_view_count }} </td>
                                 
                                  

                                  <td>
                                    0 
                                </td>
                                <td>
                                    {{ $valueccc->guru_view_count+$valueccc->siswa_view_count+$valueccc->sarpras_view_count+$valueccc->lainnya_view_count }}
                                </td>
                                <td>
                                    {{ $valueccc->guru_klik_count+$valueccc->siswa_klik_count+$valueccc->lainnya_klik_count  }}
                                </td>
                              </tr>
                                
                            <?php } ?>
                            </tbody>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'informasi') { ?>
                     <table class="table table-striped table-bordered display nowrap w-100" id="table">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="3">Pengumuman</th>
                                    <th class="align-middle" colspan="3">Agenda</th>
                                    <th class="align-middle" colspan="2">Jadwal</th>
                                    <th class="align-middle" rowspan="2">Jadwal Ujian</th>
                                    <th class="align-middle" colspan="3">Ektrakurikuler</th>
                                    <th class="align-middle" colspan="2">Unduhan</th>
                                    <th class="align-middle" colspan="4">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Siswa</th>
                                    <th class="align-middle">Guru</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Download</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Download</th>
                                </tr>
                            </thead>
                             <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->pengumuman_count }} </td>
                                  <td>  {{ $valueccc->pengumuman_komentar_count }} </td>
                                  <td>  {{ $valueccc->pengumuman_view_count }} </td>
                                  <td>  {{ $valueccc->agenda_count }} </td>
                                  <td>  {{ $valueccc->agenda_komentar_count }} </td>
                                  <td>  {{ $valueccc->agenda_view_count }} </td>
                                  <td>  {{ $valueccc->jadwal_pelajaran_view_count }} </td>
                                  <td> - </td>
                                  <td>  {{ $valueccc->jadwal_ujian_view_count }}  </td>
                                  <td>  {{ $valueccc->ekstrakurikuler_count }}  </td>
                                  <td>  {{ $valueccc->ekstrakurikuler_komentar_count }}  </td>
                                  <td>  {{ $valueccc->ekstrakurikuler_view_count }}  </td>
                                  <td>  {{ $valueccc->unduhan_count }}  </td>
                                  <td>  {{ $valueccc->unduhan_view_count }}  </td>
                                 
                                  

                                 
                                <td>
                                    {{ $valueccc->pengumuman_count+$valueccc->agenda_count+$valueccc->ekstrakurikuler_count+$valueccc->unduhan_count }}
                                </td>
                                <td>
                                  {{  
                                     $valueccc->pengumuman_komentar_count+$valueccc->agenda_komentar_count+$valueccc->ekstrakurikuler_komentar_count  }}
                                </td>
                                 <td>
                                   {{ $valueccc->pengumuman_view_count+$valueccc->agenda_view_count+$valueccc->jadwal_pelajaran_view_count+$valueccc->ekstrakurikuler_view_count }}
                                </td>
                                <td>{{ $valueccc->unduhan_count }}</td>

                              </tr>
                                
                            <?php } ?>
                        </table>
                <?php } ?>  
                <?php if ($statusexport == 'link') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="2">Link Baku</th>
                                    <th class="align-middle" colspan="2">Link Tambahan</th>
                                    <th class="align-middle" colspan="3">Menu Post</th>
                                    <th class="align-middle" colspan="2">Menu Page</th>
                                    <th class="align-middle" colspan="4">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Klik</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Klik</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Klik</th>
                                </tr>
                            </thead>
                             <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->link_baku_count }} </td>
                                  <td>  {{ $valueccc->link_baku_klik }} </td>
                                  <td>  {{ $valueccc->link_tambahan_count }} </td>
                                  <td>  {{ $valueccc->link_tambahan_klik }} </td>
                                  <td>  {{ $valueccc->menu_post_count }} </td>
                                  <td>  {{ $valueccc->menu_post_komentar_count }} </td>
                                  <td>  {{ $valueccc->menu_post_view_count }} </td>
                                 
                                  <td>  {{ $valueccc->menu_page_count }}  </td>
                                  <td>  {{ $valueccc->menu_page_view_count }}  </td>
                                  
                                <td>
                                    {{ $valueccc->link_baku_count+$valueccc->link_tambahan_count+$valueccc->menu_post_count+$valueccc->menu_page_count }}
                                </td>
                                <td>
                                  {{  $valueccc->menu_post_komentar_count
                                       }}
                                </td>
                                 <td>
                                   {{  $valueccc->menu_post_view_count+$valueccc->menu_page_view_count }}
                                </td>
                                <td>{{ $valueccc->link_baku_klik+$valueccc->link_tambahan_klik }}</td>

                              </tr>
                                
                            <?php } ?>
                        </table>
                <?php } ?>  
                <?php if ($statusexport == 'opini') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="3">Guru</th>
                                <th class="align-middle" colspan="3">Siswa</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                            </tr>
                            <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->opini_guru_count }} </td>
                                  <td>  {{ $valueccc->opini_guru_komentar_count }} </td>
                                  <td>  {{ $valueccc->opini_guru_view_count }} </td>
                                  <td>  {{ $valueccc->opini_siswa_count }} </td>
                                  <td>  {{ $valueccc->opini_siswa_komentar_count }} </td>
                                  <td>  {{ $valueccc->opini_siswa_view_count }} </td>
                                 
                                  
                                <td>
                                    {{ $valueccc->opini_guru_count+$valueccc->opini_siswa_count }}
                                </td>
                                <td>
                                  {{  $valueccc->opini_guru_komentar_count+$valueccc->opini_siswa_komentar_count
                                       }}
                                </td>
                                 <td>
                                   {{ $valueccc->opini_guru_view_count+$valueccc->opini_siswa_view_count  }}
                                </td>
                               

                              </tr>
                                
                            <?php } ?> 
                        </thead>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'osis') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="2">Tentang</th>
                                <th class="align-middle" colspan="3">Pengurus</th>
                                <th class="align-middle" colspan="3">Bidang Kegiatan</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                            </tr>
                        </thead>
                        <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                  <td>  {{ $valueccc->osis_tentang_count }} </td>
                                  <td>  {{ $valueccc->osis_tentang_view_count }} </td>
                                  <td>  {{ $valueccc->osis_pengurus_count }} </td>
                                  <td>  {{ $valueccc->osis_pengurus_view_count }} </td>
                                  <td>  {{ $valueccc->osis_pengurus_klik_count }} </td>
                                  
                                  <td>  {{ $valueccc->osis_kegiatan_count }}  </td>
                                  <td>  {{ $valueccc->osis_kegiatan_komentar_count }}  </td>
                                  <td>  {{ $valueccc->osis_kegiatan_view_count }}  </td>
                                  
                                <td>
                                    {{ $valueccc->osis_tentang_count+$valueccc->osis_pengurus_count+$valueccc->osis_kegiatan_count }}
                                </td>
                                <td>
                                  {{  $valueccc->osis_kegiatan_komentar_count
                                       }}
                                </td>
                                 <td>
                                   {{  $valueccc->osis_pengurus_view_count+$valueccc->osis_tentang_view_count+$valueccc->osis_kegiatan_view_count }}
                                </td>
                               

                              </tr>
                                
                            <?php } ?>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'pengaturan') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" rowspan="2">Menu CMS Aktif</th>
                                    <th class="align-middle" colspan="2">Tema Website</th>
                                    <th class="align-middle" colspan="2">Slide Beranda</th>
                                    <th class="align-middle" colspan="2">User Pengelola</th>
                                    <th class="align-middle" colspan="2">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Nama</th>
                                    <th class="align-middle">Warna</th>
                                    <th class="align-middle">Foto</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Admin</th>
                                    <th class="align-middle">Operator</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">View</th>
                                </tr>
                            </thead>
                            <?php foreach ($model as $key => $valueccc) { ?>



                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                   <td>  {{ $valueccc->menu_count }}  </td>
                                  <td>  {{ $valueccc->template->mTemplate->nama }} </td>
                                  <td>  {{ $valueccc->template->mTemplate->main_color }} </td>
                                  <td>  {{ $valueccc->slide_count }} </td>
                                  <td>  {{ $valueccc->slide_view_count }} </td>
                                  <td>  {{ $valueccc->user_admin_count }} </td>
                                  <td>  {{ $valueccc->user_operator_count }}  </td> 
                                <td>
                                    {{ $valueccc->slide_count+$valueccc->user_admin_count }}
                                </td>
                                <td>
                                  {{   $valueccc->slide_view_count 
                                       }}
                                </td>
                                 

                              </tr>
                                
                            <?php } ?>
                            </table>
                <?php } ?>  
                <?php if ($statusexport == 'profil') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="2">Tentang</th>
                                <th class="align-middle" colspan="2">Visi Misi</th>
                                <th class="align-middle" colspan="2">Kepsek</th>
                                <th class="align-middle" colspan="3">Prestasi Sekolah</th>
                                <th class="align-middle" colspan="3">Peminatan</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Komen</th>
                                <th class="align-middle">View</th>
                            </tr>
                        </thead>
                        <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                   <td>  {{ $valueccc->tentang_sekolah_count }}  </td>
                                  <td>  {{ $valueccc->tentang_sekolah_view_count }} </td>
                                  <td>  {{ $valueccc->visi_misi_count }} </td>
                                  <td>  {{ $valueccc->visi_misi_view_count }} </td>
                                  <td>  {{ $valueccc->kepsek_count }} </td>
                                  <td>  {{ $valueccc->kepsek_view_count }} </td>
                                  <td>  {{ $valueccc->prestasi_count }}  </td> 
                                  <td>  {{ $valueccc->prestasi_komentar_count }}  </td>
                                  <td>  {{ $valueccc->prestasi_view_count }}  </td>
                                  <td>  {{ $valueccc->peminatan_count }}  </td>
                                  <td>  {{ $valueccc->peminatan_komentar_count }}  </td>
                                  <td>  {{ $valueccc->peminatan_view_count }}  </td>
                                  <td>  {{ $valueccc->tentang_sekolah_count+$valueccc->visi_misi_count+$valueccc->kepsek_count+$valueccc->peminatan_count }}  </td>
                                  
                                <td>
                                    {{ $valueccc->peminatan_komentar_count+$valueccc->prestasi_komentar_count }}
                                </td>
                                <td>
                                  {{  $valueccc->visi_misi_view_count+$valueccc->kepsek_view_count+$valueccc->peminatan_view_count+$valueccc->prestasi_view_count+$valueccc->tentang_sekolah_view_count 
                                       }}
                                </td>
                                 

                              </tr>
                                
                            <?php } ?>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'tefa') { ?>
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle" rowspan="2">No</th>
                                <th class="align-middle" rowspan="2">Negara</th>
                                <th class="align-middle" rowspan="2">Prov</th>
                                <th class="align-middle" rowspan="2">Kab/kota</th>
                                <th class="align-middle" rowspan="2">Kec</th>
                                <th class="align-middle" rowspan="2">Kel</th>
                                <th class="align-middle" rowspan="2">Jenjang</th>
                                <th class="align-middle" rowspan="2">NPSN</th>
                                <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                <th class="align-middle" colspan="2">Komeptensi</th>
                                <th class="align-middle" colspan="2">Guru</th>
                                <th class="align-middle" colspan="2">DU/DI</th>
                                <th class="align-middle" colspan="1">Jobsheet</th>
                                <th class="align-middle" colspan="1">Jadwal Blok</th>
                                <th class="align-middle" colspan="2">Produk</th>
                                <th class="align-middle" colspan="1">Sertifikasi</th>
                                <th class="align-middle" colspan="2">Total</th>
                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                            </tr>
                        </thead>
                        <?php foreach ($model as $key => $valueccc) { ?>
                                <tr>
                                <td>    {{ $valueccc->DT_RowIndex }} </td>
                                  <td>  {{ $valueccc->negara }} </td>
                                  <td>  {{ $valueccc->provinsi }}  </td>
                                  <td>  {{ $valueccc->kab_kota }} </td>
                                  <td>  {{ $valueccc->kecamatan }} </td>
                                  <td>  {{ $valueccc->desa_kel }} </td>
                                  <td>  {{ $valueccc->jenjang }} </td>
                                  <td>  {{ $valueccc->npsn }} </td>
                                  <td>  {{ $valueccc->m_user->nama }} </td>
                                   <td>  {{ $valueccc->kompetensi_keahlian_count }}  </td>
                                  <td>  {{ $valueccc->kompetensi_keahlian_view_count }} </td>
                                  <td>  {{ $valueccc->guru_count }} </td>
                                  <td>  {{ $valueccc->guru_view_count }} </td>
                                  <td>  {{ $valueccc->dudi_count }} </td>
                                  <td>  {{ $valueccc->dudi_view_count }} </td>
                                  <td>  {{ $valueccc->jobsheet_view_count }}  </td> 
                                  <td>  {{ $valueccc->jadwal_blok_view_count }}  </td>
                                  <td>  {{ $valueccc->produk_count }}  </td>
                                  <td>  {{ $valueccc->produk_view_count }}  </td>
                                  <td>  {{ $valueccc->sertifikasi_view_count }}  </td>
                                  <td>  {{ $valueccc->kompetensi_keahlian_count+$valueccc->guru_count+$valueccc->dudi_count+$valueccc->produk_count+$valueccc->peminatan_komentar_count }}  </td>
                                  
                                
                                <td>
                                  {{  $valueccc->guru_view_count+$valueccc->dudi_view_count+$valueccc->jobsheet_view_count+$valueccc->jadwal_blok_view_count+$valueccc->produk_view_count+$valueccc->sertifikasi_view_count+$valueccc->kompetensi_keahlian_view_count 
                                       }}
                                </td>
                                 

                              </tr>
                                
                            <?php } ?>
                    </table>
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>  
                <?php if ($statusexport == 'aplikasi') { ?>
                    
                <?php } ?>