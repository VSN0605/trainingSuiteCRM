    <?php
    if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

    class ApplicationHookClass {
        function saveHookFunction($event, $arguments) {
            $GLOBALS['log']->fatal('Something has been saved in our application');
        }
    }
    ?>