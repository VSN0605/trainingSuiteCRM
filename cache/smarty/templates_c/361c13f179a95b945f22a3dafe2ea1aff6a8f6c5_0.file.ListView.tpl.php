<?php
/* Smarty version 4.5.5, created on 2025-11-11 04:29:47
  from 'C:\wamp64\www\testingCRM\include\SugarFields\Fields\Base\ListView.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6912bbbbdd30d6_32209511',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '361c13f179a95b945f22a3dafe2ea1aff6a8f6c5' => 
    array (
      0 => 'C:\\wamp64\\www\\testingCRM\\include\\SugarFields\\Fields\\Base\\ListView.tpl',
      1 => 1761628755,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6912bbbbdd30d6_32209511 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.sugar_fetch.php','function'=>'smarty_function_sugar_fetch',),));
?>

<?php echo smarty_function_sugar_fetch(array('object'=>$_smarty_tpl->tpl_vars['parentFieldArray']->value,'key'=>$_smarty_tpl->tpl_vars['col']->value),$_smarty_tpl);?>

<?php }
}
