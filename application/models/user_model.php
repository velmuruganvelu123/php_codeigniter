<?php
class User_model extends CI_Model{

    public function store($data){
        $this->db->insert('user', $data);
        return true;
    }
    public function getuser($email){
       return $this->db->where('email', $email)->get('user')->row();//chain method
    }
    public function changeUserPassword($id,$new_password){
        $this->db->set('password',$new_password)->where('id',$id)->update('user');
    }
    public function oldPasswordMatches($id, $old_password){
        $query = $this->db->where('id',$id)->where('password',$old_password)->get('user');
        if($query->num_rows()>0){
            return true;
        }
        return false;
    }

    public function getUserByEmail($email){
       return $this->db->where('email',$email)->get('user')->row();

    }
    public function getUsers(){
			return $this->db->get('user')->result();;
		}

    public function importUsers($import_data){
			$this->db->insert_batch('user',$import_data);
		}
		
}
?>