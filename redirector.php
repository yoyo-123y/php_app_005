<?php
    session_start();
    $_SESSION['errors'] = [];
    if ($_POST['type']==='signout'){
        $_SESSION['currentUser'] = [];
        header('Location: index.php');
    }else if ($_POST['type']=== 'register'){
        header('Location: register.php');

    }else if ($_POST['type']=== 'login'){
        header('Location: login.php');
    }else if ($_POST['type']=== 'home'){
        header('Location: index.php');
    }else if($_POST['type']=== 'delete'){
        $_SESSION['currentUser'] = [];
        $_SESSION['users'] = [];
    }else if($_POST['type']=== 'admin'){
        header('Location: admin_page.php');
    }else{
        echo'error';
    }