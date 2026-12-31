<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use App\Http\Requests\StoreCityRequest;
class CityController extends Controller
{
    /**
     * Daftar kota
     *
     * Menampilkan kota dengan paginasi. Boleh diakses semua peran yang sudah login.
     */
    #[QueryParameter('page', 'Nomor halaman.', required: false, type: 'int', default: 1)]
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }


    /**
     * Tambah kota
     *
     * Hanya untuk admin dan operator.
     */
    public function store(StoreCityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))->response()->setStatusCode(201);
    }


    /** GET /provinces/{province}/cities */
    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }
    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }


    /**
     * Hapus kota
     *
     * Hanya untuk admin dan operator. Ditolak jika kota masih memiliki kecamatan.
     */
    #[Response(409, 'Kota masih memiliki kecamatan.', type: 'array{message: string}')]
    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan kota
     *
     * Hanya untuk admin. Kota yang provinsinya terhapus tidak bisa dipulihkan.
     */
    #[Response(404, 'Data not found.', type: 'array{message: string}')]
    #[Response(409, 'Province is deleted.', type: 'array{message: string}')]
    /** Tugas 3: memulihkan city yang sudah dihapus (soft delete). */
    public function restore(int $id)
    {
        // Hanya mencari di data yang terhapus: ID yang tidak ada atau masih aktif dibalas 404
        $city = City::onlyTrashed()->findOrFail($id);

        abort_unless($city->province()->exists(), 409, 'Province is deleted.');

        $city->restore();

        return new CityResource($city);
    }
}
