<?php

namespace Models;

use Models\BaseModel;

class Users extends BaseModel
{
    public function check_login($username, $password)
    {
        // check if the login is valid
        $params = [
            ':username' => $username
        ];

        // check if there is a user in the database
        $this->db_connect();
        $results = $this->query(
            "SELECT id, passwrd FROM usuarios " .
            "WHERE AES_ENCRYPT(:username, '" .MYSQL_AES_KEY. "') = email " .
            "AND u_deleted_at IS NULL",
            $params);
        
        // if there is no user, returns false
        if($results->affected_rows == 0)
        {
            return [
                'status' => false
            ];
        }

        // there is a user with that name (username)
        // check if the password is correct
        if(!password_verify($password, $results->results[0]->passwrd))
        {
            return [
                'status' => false
            ];
        }

        // login is ok
        return [
            'status' => true
        ];
    }

    // =======================================================
    public function get_user_data($username)
    {
        // get all necessary user data to insert in the session
        $params = [
            ':username' => $username
        ];
        
        $this->db_connect();
        $results = $this->query(
            "SELECT " .
                "id, " .
                "AES_DECRYPT(email, '" . MYSQL_AES_KEY . "') email, " .
                "profile " .
                "FROM usuarios " .
                "WHERE AES_ENCRYPT(:username, '" . MYSQL_AES_KEY . "') = email",
            $params
        );
        
        return [
            'status' => 'success',
            'data' => $results->results[0]
        ];
    }

    public function set_user_last_login($id)
    {
        // updates the user´s last login
        $params = [
            ':id' => $id
        ];
        $this->db_connect();
        $this->non_query(
            "UPDATE usuarios SET " .
            "last_login = NOW() " .
            "WHERE id = :id"
        , $params);
    }

    // =======================================================
    public function check_current_password($current_password)
    {
        // check if the current_password is equal to the one in the database
        $params = [
            ':id_user' => $_SESSION['user']->id
        ];
        $this->db_connect();
        $results = $this->query(
            "SELECT passwrd " .
                "FROM usuarios " .
                "WHERE id = :id_user",
            $params
        );

        if (password_verify($current_password, $results->results[0]->passwrd)) {
            return [
                'status' => true
            ];
        } else {
            return [
                'status' => false
            ];
        }
    }

    // =======================================================
    public function update_user_password($new_passwrd)
    {
        // updates the current user password
        $params = [
            ':passwrd' => password_hash($new_passwrd, PASSWORD_DEFAULT),
            ':id' => $_SESSION['user']->id
        ];

        $this->db_connect();
        $this->non_query(
            "UPDATE usuarios SET " . 
            "passwrd = :passwrd, " . 
            "u_updated_at = NOW() " . 
            "WHERE id = :id"
        , $params);
    }

     // =======================================================
     public function set_code_for_recover_password($username)
     {
         // sets a code to recover the password, if the account exists
         $params = [
             ':username' => $username
         ];
         $this->db_connect();
         $results = $this->query(
             "SELECT id FROM usuarios " . 
             "WHERE AES_ENCRYPT(:username, '" . MYSQL_AES_KEY . "') = email " .
             "AND passwrd IS NOT NULL " .
             "AND u_deleted_at IS NULL"
         , $params);
        printData($results);
         // check if no agent was found
         if($results->affected_rows == 0){
             return [
                 'status' => 'error'
             ];
         }
 
         // the agent was found
 
         // generate code
         $code = rand(100000, 999999);
         $id = $results->results[0]->id;
         $params = [
             ':id' => $id,
             ':code' => $code
         ];
 
         $results = $this->non_query(
             "UPDATE usuarios SET " . 
             "code = :code " . 
             "WHERE id = :id"
         , $params);
 
         return [
             'status' => 'success',
             'id' => $id,
             'code' => $code
         ];
     }

     // =======================================================
    public function check_if_reset_code_is_correct($id, $code)
    {
        // check if the reset code is equal to the code stored in the agent row
        $params = [
            ':id' => $id,
            ':code' => $code
        ];
        $this->db_connect();
        $results = $this->query(
            "SELECT id FROM usuarios " . 
            "WHERE id = :id AND code = :code"
        , $params);
        
        if($results->affected_rows == 0){
            return [
                'status' => false
            ];
        } else {
            return [
                'status' => true
            ];
        }
    }

    // =======================================================
    public function change_user_password($id, $new_passwrd)
    {
        // updates the current user password
        $params = [
            ':id' => $id,
            ':passwrd' => password_hash($new_passwrd, PASSWORD_DEFAULT)
        ];

        $this->db_connect();
        $this->non_query(
            "UPDATE usuarios SET " . 
            "passwrd = :passwrd, " . 
            "u_updated_at = NOW() " . 
            "WHERE id = :id"
        , $params);
    }

    // =======================================================
    public function check_if_user_exists_with_same_email($email)
    {
        // check if there is a user with the $name
        $params = [
            ':email' => $email
        ];

        $this->db_connect();
        
        $results = $this->query(
            "SELECT id FROM usuarios " .
                "WHERE AES_ENCRYPT(:email, '" . MYSQL_AES_KEY . "') = email",
            $params
        );
        
        if ($results->affected_rows == 0) {
            return false;
        } else {
            return true;
        }
    }

    // =======================================================
    public function add_new_user($data)
    {
        // add new agent to the database

        // generate purl
        $chars = 'abcdefghijkabcdefghijkabcdefghijkABCDEFGHIJKABCDEFGHIJKABCDEFGHIJK';
        $purl = substr(str_shuffle($chars), 0, 20);

        $params = [
            ':profile' => $data['select_profile'],
            ':purl' => $purl
        ];

        $this->db_connect();
        $results = $this->non_query(
            "INSERT INTO usuarios VALUES(" .
                "0, " .
                "NULL, " .
                "NULL, " .
                ":profile, " .
                ":purl, " .
                "NULL, " .
                "NULL, " .
                "NOW(), " .
                "NULL, " .
                "NULL)",
            $params
        );

        if ($results->affected_rows == 0) {
            return [
                'status' => 'error'
            ];
        } else {
            return [
                'status' => 'success',
                'email' => $data['text_name'],
                'purl' => $purl
            ];
        }
    }

    // =======================================================
    public function add_new_usuarios_kit($post, $purl)
    {
        
        $params = [
            ':purl' => $purl
        ];
        
        $birthdate = new \DateTime($post['text_birthdate']);

        $this->db_connect();
        $results = $this->query(
            "SELECT id FROM usuarios WHERE purl = :purl",
            $params
        );

        $id = $results->results[0]->id;

        $params = [
            ':name' => $post['text_name'],
            ':gender' => $post['radio_gender'],
            ':birthdate' => $birthdate->format('Y-m-d H:i:s'),
            ':phone' => $post['text_phone'],
            ':id_usuario' => $id,
            ':estado' => $post['select_estado'],
            ':cidade' => $post['text_cidade']
        ];
    
        $this->db_connect();
        $this->non_query(
            "INSERT INTO usuarios_kit VALUES(" .
                "0, " .
                ":name, " .
                ":gender, " .
                ":birthdate, " .
                ":phone, " .
                ":id_usuario, " .
                ":estado,  " .
                ":cidade, " .
                "NOW(), " .
                "NULL, " .
                "NULL)",
            $params
        );

    }

    // =======================================================
    public function check_new_user_purl($purl)
    {
        // check if there is a new agent with this purl
        $params = [
            ':purl' => $purl
        ];

        $this->db_connect();
        $results = $this->query(
            "SELECT id FROM usuarios WHERE purl = :purl"
        , $params);

        if($results->affected_rows == 0){
            return [
                'status' => false
            ];
        } else {
            return [
                'status' => true,
                'id' => $results->results[0]->id
            ];
        }
    }

    // =======================================================
    public function set_user_password($id, $new_passwrd, $email)
    {
        // updates the current user password
        $params = [
            ':passwrd' => password_hash($new_passwrd, PASSWORD_DEFAULT),
            ':id' => $id,
            ':email' => $email
        ];

        $this->db_connect();
        $this->non_query(
            "UPDATE usuarios SET " . 
            "email = AES_ENCRYPT(:email, '" . MYSQL_AES_KEY . "'), " .
            "passwrd = :passwrd, " .
            "purl = NULL, " .
            "u_updated_at = NOW() " . 
            "WHERE id = :id"
        , $params);
    }
}