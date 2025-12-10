<?php
class crud extends CI_Controller //this controller model using class
{
    public function __construct()
    {
         parent::__construct();
         $this->load->database();//this is class load the database
         $this->load->model('crud_model'); // to load the modal
         $this->load->helper('url'); // load url in class 
    }

    public function savedata(){
        $this->load->view('insert'); // inserted the view load inserted the file
        if($this->input->post('save')){
        $data['first_name']=$this->input->post('first_name');
        $data['last_name']=$this->input->post('last_name');
        $data['email']=$this->input->post('email');
        $response = $this->crud_model->saverecords($data);// load the modal file inserted the database
        if($response==true){
            echo "inserted sucessfully!";
        }else{
            echo "inserted failed!";
        }
    }
    }

    public function displaydata(){
        $result['data'] = $this->crud_model->display_records();
        $this->load->view('display_records', $result);
    }

    public function updatedata(){
       $id = $this->input->get('id');
       $result['data'] = $this->crud_model->displayrecordsById($id); //this method to call the id in database to get the value
       $this->load->view('update_records',$result);
       if($this->input->post('update')){
        $first_name=$this->input->post('first_name');
        $last_name=$this->input->post('last_name');
        $email=$this->input->post('email');
        $this->crud_model->update_records($first_name, $last_name, $email, $id);
        echo "data update successfully";
       }

    }

    public function deletedata(){
        $id= $this->input->get('id');
       $response = $this->crud_model->deleteRecordById($id);
        if($response==true){
            echo "data deleted successfully";

        }else{
            echo"data not deleted";
        }
    }
}

?>