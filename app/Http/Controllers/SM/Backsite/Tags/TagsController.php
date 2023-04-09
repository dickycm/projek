<?php

namespace App\Http\Controllers\SM\Backsite\Tags;

use App\Models\Content\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Content\TagDetail;
use Illuminate\Support\Facades\Validator;

class TagsController extends Controller
{
    public function index()
    {
        return view('pages.backsite.content.tags.index');
    }

    public function datatable(Request $request)
    {
        if ($request->ajax()) {
            $data = Tag::orderBy('id', 'desc');

            return datatables()->of($data)
                ->addColumn('action', function ($data) {
                    $button = ' <div class="dropdown">
                <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li>
                    <button type="button" data-id="' . $data->id . '" data-toggle="modal" data-target="#edit-modal-tags" class="btn btn-sm mr-1 text-primary"><i class="fas fa-edit nav-icon mr-1"></i> Edit</button>
                    </li>
                    <li>
                    <button type="button" data-id="' . $data->id . '" data-toggle="modal" data-target="#modal-preview" class="btn btn-sm mr-1 text-primary"><i class="fas fa-eye nav-icon mr-1"></i> Preview</button>
                    </li>
                    <li>
                    <button class="btn_destroy btn btn-sm " id="' . $data->id . '"><i class="fas fa-trash nav-icon mr-2 text-danger"></i> Hapus</button>
                    </li>
                </ul>
            </div>';
                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => ['required', 'string'],
        ];

        $attributes = [
            'name' => 'Nama',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $htmlErrors = '<ul class="mb-0">';

            foreach ($errors as $item) {
                $htmlErrors .= '<li>' . $item . '</li>';
            }

            $htmlErrors .= '</ul>';

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'error' => $validator->errors()->all(),
                'message' => '<div class="alert alert-danger">Mohon masukkan data yang sesuai dengan formulir:<br>' . $htmlErrors . '</div>'
            ]);
        }

        DB::beginTransaction();

        try {
            $tag = Tag::create([
                'name' => $request->name,
            ]);

            $domains = $request->domain;
            foreach ($domains as $domain) {
                TagDetail::create([
                    'tag_id' => $tag->id,
                    'm_domain_id' => $domain,
                ]);
            }

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => '<div class="alert alert-success">Data berhasil ditambahkan</div>'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => '<div class="alert alert-danger">Data gagal ditambahkan</div>'
            ]);
        }
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;

            if (empty($id)) {
                return response()->json([
                    'code' => Response::HTTP_NOT_FOUND,
                    'status' => false,
                    'message' => '<div class="alert alert-danger">ID tidak ditemukan</div>'
                ]);
            }

            $data = Tag::findOrFail($id);
            $domains = TagDetail::with('domain_id')->where('tag_id', $id)->get();
            $dataDomain = [];
            foreach ($domains as $domain) {
                $dataDomain[] = [
                    'id' => $domain->m_domain_id,
                    'text' => $domain->domain_id->domain,
                ];
            }
            if (empty($data)) {
                return response()->json([
                    'code' => Response::HTTP_NOT_FOUND,
                    'status' => false,
                    'message' => '<div class="alert alert-danger">Data tidak ditemukan</div>'
                ]);
            }

            $view = view('pages.backsite.content.tags.edit_body')
                ->with([
                    'data' => $data,
                    'domains' => $dataDomain,
                ])->render();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'data' => $view,
                'message' => '<div class="alert alert-success">Data berhasil diambil</div>'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => ['required', 'string'],
        ];

        $attributes = [
            'name' => 'Nama',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $htmlErrors = '<ul class="mb-0">';

            foreach ($errors as $item) {
                $htmlErrors .= '<li>' . $item . '</li>';
            }

            $htmlErrors .= '</ul>';

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'error' => $validator->errors()->all(),
                'message' => '<div class="alert alert-danger">Mohon masukkan data yang sesuai dengan formulir:<br>' . $htmlErrors . '</div>'
            ]);
        }

        DB::beginTransaction();

        try {

            $tag = Tag::findOrFail($id)->update([
                'name' => $request->name,
            ]);

            $domains = $request->domain;
            TagDetail::where('tag_id', $id)->delete();

            foreach ($domains as $domain) {
                TagDetail::create([
                    'tag_id' => $id,
                    'm_domain_id' => $domain,
                ]);
            }

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => '<div class="alert alert-success">Data berhasil diperbarui</div>'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            dd($e->getMessage());
            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => '<div class="alert alert-danger">Data gagal diperbarui</div>'
            ]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $data = Tag::query()
                ->find($id);

            if (!$data) {

                return response()->json([
                    'code' => Response::HTTP_NOT_ACCEPTABLE,
                    'status' => false,
                    'message' => 'Data tidak boleh dihapus'
                ]);
            }

            $data->delete();

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => 'Data gagal dihapus'
            ]);
        }
    }

    public function datatablePreview(Request $request)
    {
        if ($request->ajax()) {
            $data = TagDetail::query()
                ->where('tag_id', $request->id)
                ->latest();

            return datatables()->of($data)
                ->editColumn('tag_id', function ($row) {
                    return '<a href="#" class="text-link"><span class="d-inline-block text-truncate" style="max-width: 200px;">' . $row->domain_id->domain . '</span></a>';
                })
                ->rawColumns([
                    'tag_id',
                ])
                ->make(true);
        }
    }
}
