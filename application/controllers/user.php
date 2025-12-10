<?php
    class user extends CI_controller{
        public function __construct()
        {
            parent::__construct();
            $this->load->helper('url');
            $this->load->library('form_validation');
            $this->load->model('user_model');
            $this->load->database();
            $this->load->library('session');

        }
            
        //this is library is used for once used in form valiation not repeated in other method.


        public function signup(){

            // $this->load->helper('url');
            // $this->load->library('form_validation');
            $this->load->view('signup_form');
        }

        public function submit(){
            // $this->load->helper('url');
            // $this->load->library('form_validation');
            $this->form_validation->set_rules('email','Email', 'required | is_unique[user.email]',array('is_unique'=>'Email is already exists'));
            if($this->form_validation->run()==FALSE){
                 $this->load->view('signup_form');
            }else{
            $data['name']= $this->input->post('name');
            $data['email']= $this->input->post('email');
            $data['password']= $this->input->post('password');

            // $this->load->database();
            // $this->load->model('user_model');
            $responds = $this->user_model->store($data);
            if($responds==true){
                echo "inserted successfully!";
            }else{
                echo "FAILED TO INSERTED";
            }
            }       
        }
        public function login(){
            // $this->load->helper('url');
            // $this->load->library('session');
            if($this->session->has_userdata('id')){
                redirect('user/home1');
            }

            
            $this->load->library('form_validation');
            $this->load->view('login_form');            
        }
        public function login_user(){
            // $this->load->library('form_validation');
            // $this->load->helper('url');
            $this->form_validation->set_rules('email','Email','required');
            $this->form_validation->set_rules('password','Password','required');
            if($this->form_validation->run()==FALSE){
                 $this->load->view('login_form');
            }else{
                $email = $this->input->post('email');
                $password = $this->input->post('password');
                // $this->load->database();
                // $this->load->model('user_model');
                if($user = $this->user_model->getUser($email)){
                    if($user->password ==$password){
                        $this->load->library('session');
                        $this->session->set_userdata('id',$user->id);
                        redirect('user/home1');
                    }else{
                        echo "login Error!";
                    }
                }else{
                echo "No account in this email!";
                }
            }           
        }
        public function home1(){
            // $this->load->helper('url');
            $this->load->view('home1');
        }
        public function logout(){
            // $this->load->helper('url');
            // $this->load->library('session');
            $this->session->unset_userdata('id');
            redirect('user/login');
        }

        public function change_password(){
            //  $this->load->helper('url');
            //  $this->load->library('session');
            if($this->session->has_userdata('id')){
                $this->load->view('change_password_form');
            }else{
                redirect('user/login');
            }
        }

        public function update_password(){
            $this->form_validation->set_rules('old_password','Old Password','required');
            $this->form_validation->set_rules('new_password','New Password','required');
            $this->form_validation->set_rules('confirm_password','Confirm Password','required|matches[new_password]');

            if($this->form_validation->run()==FALSE){

                $this->load->view('change_password_form');
            }else{
                $old_password = $this->input->post('old_password');
                $new_password = $this->input->post('new_password');                
            
            if(strcmp($old_password, $new_password)==0){
                $message = "New password should be different password";

            }else{
                $id= $this->session->userdata('id');
                if($this->user_model->oldPasswordMatches($id,$old_password)){

                $this->user_model->changeUserPassword($id,$new_password);
                $message = "password changed sucessfully";
                }else{
                    $message = "your old password is worng";
                }
                
                
                }
                    $this->load->view('change_password_form',array('message'=>$message));
            }

        }

        public function forgot_password(){
            $this->load->view('forgot_password');
        }
        public function send_password(){
            $this->form_validation->set_rules('email','Email','required');
            if($this->form_validation->run()==FALSE){
                $this->load->view('forgot_password');
            }else{
                $email = $this->input->post('email');
                if($user=$this->user_model->getUserByEmail($email)){
                    $to =$email;
                    $subject ="password";
                    $message = "your password is ".$user->password;
                    $headers = "From:contact@jvlcode.com\r\n";
                    mail($to,$subject,$message,$headers);
                    echo "Email has been sent!. please check your inbox";

                }else{
                    echo "No user with this email exists";
                }
            }
        }
                  
    }
?>