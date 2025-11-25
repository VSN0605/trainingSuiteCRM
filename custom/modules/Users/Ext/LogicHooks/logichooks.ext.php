<?php 
 //WARNING: The contents of this file are auto-generated



// $hook_version = 1; 
// $hook_array = Array(); 

// custom created array;
$hook_array['after_login'][] = Array(
    1,
    'Execute custom code after user login',
    'custom/modules/Users/UserHooksClass.php',
    'UserHooksClass',
    'afterLoginMethod'
);

$hook_array['after_logout'][] = Array(
    2,
    'Execute custom code after user logout',
    'custom/modules/Users/UserHooksClass.php',
    'UserHooksClass',
    'afterLogoutMethod'
);
?>