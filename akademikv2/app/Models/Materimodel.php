<?php namespace App\Models;

use CodeIgniter\Model;

class Materimodel extends Model
{
    protected $table      = 'materi';
    protected $primaryKey = 'materi_id ';
    protected $allowedFields = ['materi_id','materi_nm','status_cd'];
    
    public function getMateri() {
        return $this->db->table('materi')
                        ->select('*')
                        ->where('status_cd','normal')
                        ->get();
    }

    public function simpanmateri($data) {
        return $this->db->table('materi')
                        ->insert($data);
    }

    public function getMateriById($materi_id) {
        return $this->db->table("materi")
                        ->select("*")
                        ->where("materi_id",$materi_id)
                        ->get();
    }

    public function updatemateri($materi_id,$data) {
        return $this->db->table('materi')
                        ->set($data)
                        ->where('materi_id',$materi_id)
                        ->update();
    }
}
