<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Idev\EasyAdmin\app\Http\Controllers\DefaultController;

class PegawaiController extends DefaultController
{
    protected $modelClass = Pegawai::class;
    protected $title;
    protected $generalUri;
    protected $tableHeaders;
    // protected $actionButtons;
    // protected $arrPermissions;
    protected $importExcelConfig;

    public function __construct()
    {
        $this->title = 'Pegawai';
        $this->generalUri = 'pegawai';
        // $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_delete'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'pegawai_id', 'column' => 'pegawai_id', 'order' => true],
            ['name' => 'pegawai_pin', 'column' => 'pegawai_pin', 'order' => true],
            ['name' => 'pegawai_nip', 'column' => 'pegawai_nip', 'order' => true],
            ['name' => 'pegawai_nama', 'column' => 'pegawai_nama', 'order' => true],
            ['name' => 'pegawai_alias', 'column' => 'pegawai_alias', 'order' => true],
            ['name' => 'pegawai_pwd', 'column' => 'pegawai_pwd', 'order' => true],
            ['name' => 'pegawai_rfid', 'column' => 'pegawai_rfid', 'order' => true],
            ['name' => 'pegawai_privilege', 'column' => 'pegawai_privilege', 'order' => true],
            ['name' => 'pegawai_telp', 'column' => 'pegawai_telp', 'order' => true],
            ['name' => 'pegawai_status', 'column' => 'pegawai_status', 'order' => true],
            ['name' => 'tempat_lahir', 'column' => 'tempat_lahir', 'order' => true],
            ['name' => 'tgl_lahir', 'column' => 'tgl_lahir', 'order' => true],
            ['name' => 'pembagian1_id', 'column' => 'pembagian1_id', 'order' => true],
            ['name' => 'pembagian2_id', 'column' => 'pembagian2_id', 'order' => true],
            ['name' => 'pembagian3_id', 'column' => 'pembagian3_id', 'order' => true],
            ['name' => 'tgl_mulai_kerja', 'column' => 'tgl_mulai_kerja', 'order' => true],
            ['name' => 'tgl_resign', 'column' => 'tgl_resign', 'order' => true],
            ['name' => 'gender', 'column' => 'gender', 'order' => true],
            ['name' => 'tgl_masuk_pertama', 'column' => 'tgl_masuk_pertama', 'order' => true],
            ['name' => 'photo_path', 'column' => 'photo_path', 'order' => true],
            ['name' => 'tmp_img', 'column' => 'tmp_img', 'order' => true],
            ['name' => 'nama_bank', 'column' => 'nama_bank', 'order' => true],
            ['name' => 'nama_rek', 'column' => 'nama_rek', 'order' => true],
            ['name' => 'no_rek', 'column' => 'no_rek', 'order' => true],
            ['name' => 'password_fio_desktop', 'column' => 'password_fio_desktop', 'order' => true],
            ['name' => 'status_login_fio_desktop', 'column' => 'status_login_fio_desktop', 'order' => true],
            ['name' => 'new_pegawai_id', 'column' => 'new_pegawai_id', 'order' => true],

            // ['name' => 'Created at', 'column' => 'created_at', 'order' => true],
            // ['name' => 'Updated at', 'column' => 'updated_at', 'order' => true],
        ];


        $this->importExcelConfig = [
            'primaryKeys' => [''],
            'headers' => []
        ];
    }


    protected function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = $this->modelClass::where('id', $id)->first();
        }

        $fields = [];

        return $fields;
    }


    protected function rules($id = null)
    {
        $rules = [];

        return $rules;
    }


    protected function defaultDataQuery()
    {
        $filters = [];
        $orThose = null;
        $orderBy = 'pegawai_id';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }

        $dataQueries = $this->modelClass::where($filters)
            ->where(function ($query) use ($orThose) {
                $efc = ['#',  'id'];

                foreach ($this->tableHeaders as $key => $th) {
                    if (array_key_exists('search', $th) && $th['search'] == false) {
                        $efc[] = $th['column'];
                    }
                    if (!in_array($th['column'], $efc)) {
                        if ($key == 0) {
                            $query->where($th['column'], 'LIKE', '%' . $orThose . '%');
                        } else {
                            $query->orWhere($th['column'], 'LIKE', '%' . $orThose . '%');
                        }
                    }
                }
            })
            ->orderBy($orderBy, $orderState);

        return $dataQueries;
    }
}
