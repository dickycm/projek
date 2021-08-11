<?php

namespace App\Http\Controllers\SM\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use App\Services\CmsSekolahService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TefaController extends Controller
{
    public function index()
    {
        return view('pages.backsite.cms-sekolah.tefa.index');
    }

    public function datatable(Request $request)
    {
        $data = CmsSekolahService::getDomains($request, [
            'm_domain.jenjang' => 'SMK/MAK'
        ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('kompetensi_keahlian_count', function ($data) use ($request) {
                $data->loadCount([
                    'tefa_kompetensi_keahlian as kompetensi_keahlian_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->kompetensi_keahlian_count;
            })
            ->addColumn('kompetensi_keahlian_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as kompetensi_keahlian_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('nama_menu', 'Kompetensi Keahlian');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->kompetensi_keahlian_view_count;
            })
            ->addColumn('guru_count', function ($data) use ($request) {
                $data->loadCount([
                    'tefa_guru as guru_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->guru_count;
            })
            ->addColumn('guru_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as guru_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'tefa_guru');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->guru_view_count;
            })
            ->addColumn('dudi_count', function ($data) use ($request) {
                $data->loadCount([
                    'tefa_mitra as dudi_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->dudi_count;
            })
            ->addColumn('dudi_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as dudi_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'du-di');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->dudi_view_count;
            })
            ->addColumn('jobsheet_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as jobsheet_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'jobsheet');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->jobsheet_view_count;
            })
            ->addColumn('jadwal_blok_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as jadwal_blok_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'jadwal-blok');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->jadwal_blok_view_count;
            })
            ->addColumn('produk_count', function ($data) use ($request) {
                $data->loadCount([
                    'tefa_produk_detail as produk_count' => function ($q) use ($request) {
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->produk_count;
            })
            ->addColumn('produk_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as produk_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'produk');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->produk_view_count;
            })
            ->addColumn('sertifikasi_view_count', function ($data) use ($request) {
                $data->loadCount([
                    'log_viewer as sertifikasi_view_count' => function ($q) use ($request) {
                        $q->whereHas('menu', function ($qq) {
                            $qq->where('slug', 'sertifikasi');
                        });
                        if ($request->has('mulai')) {
                            $q->where('dibuat_tgl', $request->mulai);
                        }
                        if ($request->has('sampai')) {
                            $q->where('dibuat_tgl', $request->sampai);
                        }
                    }
                ]);

                return $data->sertifikasi_view_count;
            })
            ->make(true);
    }
}
