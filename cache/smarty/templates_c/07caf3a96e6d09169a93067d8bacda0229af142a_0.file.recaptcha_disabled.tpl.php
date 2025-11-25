<?php
/* Smarty version 4.5.5, created on 2025-11-11 11:14:42
  from 'C:\wamp64\www\testingCRM\include\utils\recaptcha_disabled.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_69131aa26712a7_26429850',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '07caf3a96e6d09169a93067d8bacda0229af142a' => 
    array (
      0 => 'C:\\wamp64\\www\\testingCRM\\include\\utils\\recaptcha_disabled.tpl',
      1 => 1761628738,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69131aa26712a7_26429850 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
>

  /**
   * Login Screen Validation
   */
  function validateAndSubmit() {
      generatepwd();
    }

  /**
   * Password reset screen validation
   */
  function validateCaptchaAndSubmit() {
      document.getElementById('username_password').value = document.getElementById('new_password').value;
      document.getElementById('ChangePasswordForm').submit();
    }
<?php echo '</script'; ?>
>
<?php }
}
