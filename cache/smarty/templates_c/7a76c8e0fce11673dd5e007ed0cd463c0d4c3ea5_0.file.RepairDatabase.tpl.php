<?php
/* Smarty version 4.5.5, created on 2025-11-11 04:29:23
  from 'C:\wamp64\www\testingCRM\modules\Administration\templates\RepairDatabase.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6912bba37deb14_50567492',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7a76c8e0fce11673dd5e007ed0cd463c0d4c3ea5' => 
    array (
      0 => 'C:\\wamp64\\www\\testingCRM\\modules\\Administration\\templates\\RepairDatabase.tpl',
      1 => 1761628712,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6912bba37deb14_50567492 (Smarty_Internal_Template $_smarty_tpl) {
?>
<h3 class="error" style="width:100%"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_DIFFERENCES'];?>
</h3>
<p><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_TEXT'];?>
</p>
<form name="RepairDatabaseForm" method="post">
<input type="hidden" name="module" value="Administration"/>
<input type="hidden" name="action" value="repairDatabase"/>
<input type="hidden" name="raction" value="execute"/>
<textarea name="sql" rows="14" cols="150" id="repairsql"><?php echo $_smarty_tpl->tpl_vars['qry_str']->value;?>
</textarea>
<br/>
<input type="button" class="button" value="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_EXECUTE'];?>
" onClick="document.RepairDatabaseForm.submit();"/> 
<input type="button" class="button" value="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_EXPORT'];?>
" onClick="document.RepairDatabaseForm.raction.value='export'; document.RepairDatabaseForm.submit();"/>
<?php echo '<script'; ?>
>document.getElementById('repairsql').scrollIntoView(false);<?php echo '</script'; ?>
>
<?php }
}
