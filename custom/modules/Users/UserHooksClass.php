<?php
    if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

    class UserHooksClass {

        // operation perform after login
        function afterLoginMethod($bean, $event, $arguments) {
            $GLOBALS['log']->fatal('calling - after login, user login time is '. date("y-m-d h-i-s"));
        }

        // operation perform after logout
        function afterLogoutMethod($bean, $event) {
            $GLOBALS['log']->fatal('calling - user logged out successfully at '. date('d-m-Y H:i:s'));
        }
    }
?>