<?php

namespace App\Http\Controllers\SM\Backsite\Tags;

use App\Models\Content\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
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
            Tag::create($validator->validated());

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => '<div class="alert alert-success">Data berhasil ditambahkan</div>'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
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
            Tag::query()
                ->findOrFail($id)
                ->update($validator->validated());

            DB::commit();

            return response()->json([
                'code' => Response::HTTP_OK,
                'status' => true,
                'message' => '<div class="alert alert-success">Data berhasil diperbarui</div>'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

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
            dd($e->getMessage());

            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'status' => false,
                'message' => 'Data gagal dihapus'
            ]);
        }
    }
}
