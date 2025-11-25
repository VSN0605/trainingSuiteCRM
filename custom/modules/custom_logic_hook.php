<?php
 
$hook_version = 1; 
$hook_array = Array(); 
// position, file, function 
$hook_array['after_save'] = Array(); 
$hook_array['after_save'][] = Array(
    1, 
    'Some entry has been created in our application', // description
    'custom/application_hooks/application_changes.php', // file path to store logic
    'ApplicationHookClass', // class name
    'saveHookFunction' // function name
); 



?>