<?php

namespace App\Http\Controllers;

use App\Models\ModelDevisi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;

class DevisiController extends Controller
{
    public $devisi;
    function __construct()
    {
        $this->devisi = new ModelDevisi();
    }

    public function index()
    {
        $data = ModelDevisi::all();
        return response()->json([
            'success' => true,
            'data' => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        if ($request->nama == '') {
            $path = $request->file;

            $data = Excel::toArray(new class implements ToArray {
                public function array(array $array)
                {
                    return $array[0];
                }
            }, $path);

            foreach (array_slice($data[0], 1) as $sheet) {
                $record = $this->devisi::create([
                    'name_devisi' => $sheet[1]
                ]);
            }
        } else {
            $record = $this->devisi::create([
                'name_devisi' => $request->nama
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan'
        ], 201);
    }

    public function show(Request $request)
    {
        $record = $this->devisi::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $record,
        ], 200);
    }

    public function update(Request $request)
    {
        $record = $this->devisi::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->update([
            'name_devisi' => $request->nama
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully!',
            'data' => $record,
        ], 200);
    }

    public function destroy(Request $request)
    {
        $record = $this->devisi::find($request->id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found!',
            ], 404);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully!',
        ], 200);
    }
}