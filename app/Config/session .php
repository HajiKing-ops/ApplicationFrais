<?php

    function is_logged_in()
    {
        $has_loggin = false;
        if(isset($_SESSION['user_id']))
            {
                $has_loggin = true;
            }
        return $has_loggin;
    }

    function require_login()
    {
        if (!is_logged_in())
            {
                header("Location: /index.php");
                exit();
            }
    }

    function require_role($role)
    {
        if(!is_logged_in())
            {
                header("Location: /index.php");
                exit;
            }

        if($_SESSION['user_role'] != $role)
            {
                header("Location: /index.php");
                exit;
            }
    }
    

    function get_session_user()
    {
        if(!is_logged_in())
            {
                return null;
            }
        return [
            'user_id' => $_SESSION['user_id'],
            'role' => $_SESSION['user_role'],
            'name' => $_SESSION['user_name']
        ];
      
    }


?>