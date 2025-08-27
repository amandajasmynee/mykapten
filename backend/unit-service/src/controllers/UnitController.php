<?php
namespace Controllers;

use Models\Unit;

class UnitController
{
    // ==== helpers kecil biar respons konsisten ====
    private static function ok($data, $meta = null, $code = 200){
        http_response_code($code);
        header('Content-Type: application/json');
        $out = ['status' => 'success', 'data' => $data];
        if ($meta !== null) $out['meta'] = $meta;
        echo json_encode($out); exit;
    }
    private static function err($message, $code = 400){
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => $message]); exit;
    }
    private static function paginate(){
        $page = max(1, (int)($_GET['page'] ?? 1));
        $per  = max(1, min(100, (int)($_GET['per_page'] ?? 10)));
        $off  = ($page - 1) * $per;
        return [$page, $per, $off];
    }
    private static function meta($page, $per, $total){
        $last = (int)ceil($total / $per);
        $from = $total ? ($page-1)*$per + 1 : 0;
        $to   = min($page*$per, $total);
        return [
            'current_page' => $page,
            'last_page'    => $last,
            'total'        => $total,
            'per_page'     => $per,
            'from'         => $from,
            'to'           => $to,
        ];
    }

    // ==== endpoint ====

    // GET /api/units?page=&per_page=
    public static function index(){
        [$page,$per,$off] = self::paginate();
        $total = Unit::count();
        $rows  = Unit::orderBy('id','desc')->skip($off)->take($per)->get();
        self::ok($rows, self::meta($page,$per,$total));
    }

    // GET /api/units/all  (buat dropdown)
    public static function all(){
        $rows = Unit::orderBy('nama_unit','asc')->get(['id','kode_unit','nama_unit']);
        self::ok($rows);
    }

    // POST /api/units   (JSON: {kode_unit, nama_unit})
    public static function store(){
        $in   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $kode = strtoupper(trim($in['kode_unit'] ?? ''));
        $nama = trim($in['nama_unit'] ?? '');

        if ($kode==='' || $nama==='') self::err('kode_unit dan nama_unit wajib diisi', 422);

        $exists = Unit::whereRaw('LOWER(kode_unit) = LOWER(?)', [$kode])->exists();
        if ($exists) self::err('kode_unit sudah digunakan', 409);

        $unit = Unit::create(['kode_unit'=>$kode, 'nama_unit'=>$nama]);
        self::ok($unit, null, 201);
    }

    // PATCH /api/units/{id}   (JSON parsial)
    public static function update(int $id){
        $in   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $unit = Unit::find($id);
        if (!$unit) self::err('Not Found', 404);

        $touched = false;

        if (isset($in['kode_unit']) && $in['kode_unit']!=='') {
            $kode = strtoupper(trim($in['kode_unit']));
            $exists = Unit::whereRaw('LOWER(kode_unit)=LOWER(?)', [$kode])
                          ->where('id','<>',$id)->exists();
            if ($exists) self::err('kode_unit sudah digunakan', 409);
            $unit->kode_unit = $kode;
            $touched = true;
        }

        if (array_key_exists('nama_unit', $in)) {
            $unit->nama_unit = trim($in['nama_unit']);
            $touched = true;
        }

        if (!$touched) self::err('Tidak ada field untuk diupdate', 422);

        $unit->save();
        self::ok($unit);
    }

    // DELETE /api/units/{id}
    public static function destroy(int $id){
        $unit = Unit::find($id);
        if (!$unit) self::err('Not Found', 404);
        $unit->delete();
        self::ok(['message' => 'deleted']);
    }
}
