<?php
/* Smarty version 4.5.5, created on 2025-11-11 04:29:43
  from 'C:\wamp64\www\testingCRM\themes\SuiteP\include\ListView\ListViewSelectObjects.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6912bbb7dd76d2_44791376',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '93788558446c55a6b0ab19ef6c05f6afa08b4d53' => 
    array (
      0 => 'C:\\wamp64\\www\\testingCRM\\themes\\SuiteP\\include\\ListView\\ListViewSelectObjects.tpl',
      1 => 1761628761,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6912bbb7dd76d2_44791376 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="selectedRecords label hidden"><?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_LISTVIEW_SELECTED_OBJECTS'];?>
</div><div class="selectedRecords value hidden"><?php echo $_smarty_tpl->tpl_vars['TOTAL_ITEMS_SELECTED']->value;?>
</div>
<input type='hidden' id='selectCountTop' name='selectCount[]' value='<?php echo $_smarty_tpl->tpl_vars['TOTAL_ITEMS_SELECTED']->value;?>
' />

<?php echo '<script'; ?>
>

    $(document).ready(function () {
        setInterval(function () {
            sListView.toggleSelected();
        }, 100);
    });

<?php echo '</script'; ?>
><?php }
}
