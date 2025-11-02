<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer as ModelsCustomer;

class Customer extends Controller
{
    public function index(){
        $customers = ModelsCustomer::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Data customer berhasil diambil.',
            'data' => $customers
        ], 200);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
        ]);

        if($validator->fails()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $customer = ModelsCustomer::create($validator->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Data customer berhasil dibuat.',
            'data'    => $customer
        ], 201);
    }

    public function show($id){
        $customer = ModelsCustomer::find($id); // bisa juga pakai method findOrFail

        if(!$customer){
            return response()->json([
                'status' => 'error',
                'message' => 'Data customer tidak ditemukan.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data customer berhasil diambil.',
            'data' => $customer
        ], 200);
    }

    public function update(Request $request, $id){
        $customer = ModelsCustomer::find($id); // bisa juga pakai method findOrFail

        if(!$customer){
            return response()->json([
                'status' => 'error',
                'message' => 'Data customer tidak ditemukan.',
                'data' => null
            ], 404);
        }

        $validatedData = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name'  => 'sometimes|string|max:255',
        ]);

        $customer->update($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Data customer berhasil diperbarui.',
            'data' => $customer
        ], 200);
    }

    public function destroy($id){
        $customer = ModelsCustomer::find($id); // bisa juga pakai method findOrFail

        if(!$customer){
            return response()->json([
                'status' => 'error',
                'message' => 'Data customer tidak ditemukan.',
                'data' => null
            ], 404);
        }

        $customer->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data customer berhasil dihapus.',
            'data' => null
        ], 200);
    }
}
