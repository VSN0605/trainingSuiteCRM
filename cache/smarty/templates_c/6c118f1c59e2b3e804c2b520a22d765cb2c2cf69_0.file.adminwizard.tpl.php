<?php
/* Smarty version 4.5.5, created on 2025-11-11 11:14:59
  from 'C:\wamp64\www\testingCRM\modules\Configurator\tpls\adminwizard.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_69131ab3a32e71_28723026',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6c118f1c59e2b3e804c2b520a22d765cb2c2cf69' => 
    array (
      0 => 'C:\\wamp64\\www\\testingCRM\\modules\\Configurator\\tpls\\adminwizard.tpl',
      1 => 1761628734,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69131ab3a32e71_28723026 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.sugar_getjspath.php','function'=>'smarty_function_sugar_getjspath',),1=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.sugar_help.php','function'=>'smarty_function_sugar_help',),2=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.sugar_translate.php','function'=>'smarty_function_sugar_translate',),3=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.html_options.php','function'=>'smarty_function_html_options',),4=>array('file'=>'C:\\wamp64\\www\\testingCRM\\include\\Smarty\\plugins\\function.sugar_getimage.php','function'=>'smarty_function_sugar_getimage',),));
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html <?php echo $_smarty_tpl->tpl_vars['langHeader']->value;?>
>
<head>
<link rel="SHORTCUT ICON" href="<?php echo $_smarty_tpl->tpl_vars['FAVICON_URL']->value;?>
">
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_CHARSET'];?>
">
<title><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_TITLE'];?>
</title>
<?php echo $_smarty_tpl->tpl_vars['SUGAR_JS']->value;?>

<?php echo $_smarty_tpl->tpl_vars['SUGAR_CSS']->value;?>

<?php echo $_smarty_tpl->tpl_vars['CSS']->value;?>

</head>

<?php echo '<script'; ?>
 type='text/javascript'>
function disableReturnSubmission(e) {
   var key = window.event ? window.event.keyCode : e.which;
   return (key != 13);
}
<?php echo '</script'; ?>
>

<body class="yui-skin-sam">
<div id="main">
    <div id="content">
        <table style="width:auto;height:600px;" align="center"><tr><td align="center">
        
<form name="AdminWizard" id="AdminWizard" enctype='multipart/form-data' method="POST" action="index.php" onkeypress="return disableReturnSubmission(event);">
<input type='hidden' name='action' value='SaveAdminWizard'/>
<input type='hidden' name='module' value='Configurator'/>
<span class='error'><?php echo $_smarty_tpl->tpl_vars['error']->value['main'];?>
</span>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo smarty_function_sugar_getjspath(array('file'=>'cache/include/javascript/sugar_grp_yui_widgets.js'),$_smarty_tpl);?>
"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo smarty_function_sugar_getjspath(array('file'=>'modules/Emails/javascript/vars.js'),$_smarty_tpl);?>
"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo smarty_function_sugar_getjspath(array('file'=>'cache/include/javascript/sugar_grp_emails.js'),$_smarty_tpl);?>
"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo smarty_function_sugar_getjspath(array('file'=>'modules/Users/User.js'),$_smarty_tpl);?>
"><?php echo '</script'; ?>
>

<div class="dashletPanelMenu wizard">

<div class="bd">

<div id="welcome" class="screen">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <div class="edit view">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <th align="left" scope="row" colspan="4"><h2><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_WELCOME_TITLE'];?>
</h2></th>
            </tr>
            <tr>
                <td scope="row">
              <p><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_WELCOME'];?>
</p>
				<div class="userWizWelcome"><img src='include/images/sugar_wizard_welcome.jpg' alt='<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WELCOME'];?>
' border='0' width='765px' height='325px'></div>
                </td>
            </tr>
            </table>
            </div>
        </td>
    </tr>
    </table>
    <div class="nav-buttons">
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SKIP_BUTTON'];?>
"  
            onclick="document.location.href='<?php echo $_smarty_tpl->tpl_vars['SKIP_URL']->value;?>
';" class="button"  
            type="button" name="cancel" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SKIP_BUTTON'];?>
  " id="skip_tab" />&nbsp;
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
"
            class="button primary" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
  "
            onclick="SugarWizard.changeScreen('system',false);" id="next_tab_system" />
    </div>
</div>

<div id="system" class="screen">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <div class="edit view">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <th align="left" scope="row" colspan="4"><h2><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SYSTEM_TITLE'];?>
</h2></th>
            </tr>
            <tr>
                <td align="left" scope="row" colspan="4"><i><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SYSTEM_DESC'];?>
</i></td>
            </tr>
            <tr>
                <td scope="row" width='15%' nowrap><?php echo $_smarty_tpl->tpl_vars['MOD']->value['SYSTEM_NAME_WIZARD'];?>
&nbsp;<?php echo smarty_function_sugar_help(array('text'=>$_smarty_tpl->tpl_vars['MOD']->value['SYSTEM_NAME_HELP']),$_smarty_tpl);?>
</td>
                <td width='35%'>
                    <input type='text' name='system_name' value='<?php echo $_smarty_tpl->tpl_vars['settings']->value['system_name'];?>
' />
                </td>
            </tr>
            <tr>
                <td scope="row" width='12%' nowrap><?php echo $_smarty_tpl->tpl_vars['MOD']->value['NEW_LOGO'];?>
&nbsp;<?php echo smarty_function_sugar_help(array('text'=>$_smarty_tpl->tpl_vars['MOD']->value['NEW_LOGO_HELP_NO_SPACE']),$_smarty_tpl);?>

                </td>
                <td  width='35%'>
                    <div id="container_upload"></div>
                    <input type='text' id='company_logo' name='company_logo' style="display:none" />
                </td>
            </tr>
            <tr>
                <td scope="row" width='12%' nowrap><?php echo $_smarty_tpl->tpl_vars['MOD']->value['CURRENT_LOGO'];?>
&nbsp;<?php echo smarty_function_sugar_help(array('text'=>$_smarty_tpl->tpl_vars['MOD']->value['CURRENT_LOGO_HELP']),$_smarty_tpl);?>
</td>
                <td width='35%' >
                    <img id="company_logo_image" alt='<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_LOGO'];?>
' src='<?php echo $_smarty_tpl->tpl_vars['company_logo']->value;?>
' />
                </td>
            </tr>
            </table>
            </div>
        </td>
    </tr>
    </table>
    <div class="nav-buttons">
            <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
"
                class="button" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
  "
                onclick="SugarWizard.changeScreen('welcome',true);" id="previous_tab_welcome" />&nbsp;
            <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
"
                class="button primary" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
  "
            <?php if ($_smarty_tpl->tpl_vars['silentInstall']->value) {?>
                onclick="SugarWizard.changeScreen('scenarios',false);" id="next_tab_scenarios" />
            <?php } else { ?>
                onclick="SugarWizard.changeScreen('locale',false);" id="next_tab_locale" />
            <?php }?>
    </div>
</div>

<!-- move of scenarios from the user wizard to the admin wizard -->
<div id="scenarios" class="screen">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td>
                <div class="edit view">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <th width="100%" align="left" scope="row" colspan="4">
                                <h2><span><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SCENARIOS'];?>
</span></h2>
                            </th>
                        </tr>
                        <tr>
                            <td align="left" scope="row" colspan="4"><i><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SCENARIOS_DESC'];?>
</i></td>
                        </tr>
                        <?php if (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'count' ][ 0 ], array( $_smarty_tpl->tpl_vars['scenarios']->value )) > 0) {?>
                            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['scenarios']->value, 'item', false, 'key');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
                                <tr>
                                    <td scope="row" nowrap="nowrap"><span><?php echo $_smarty_tpl->tpl_vars['item']->value['title'];?>
:</span>&nbsp;<?php echo smarty_function_sugar_help(array('text'=>$_smarty_tpl->tpl_vars['item']->value['description']),$_smarty_tpl);?>
</td>
                                    <td colspan="3"><span><input type='checkbox' name='scenarios[]' value=<?php echo $_smarty_tpl->tpl_vars['item']->value['key'];?>
 checked>  <?php echo $_smarty_tpl->tpl_vars['item']->value['moduleOverview'];?>
</span></td>
                                </tr>
                            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                        <?php } else { ?>
                            <h3>$LBL_WIZARD_SCENARIOS_EMPTY_LIST</h3>
                        <?php }?>
                    </table>
                </div>
            </td>
        </tr>
    </table>
    <div class="nav-buttons">

        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
"
               class="button" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
  "
               onclick="SugarWizard.changeScreen('system',true);" id="previous_tab_system" />&nbsp;
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
"
               class="button primary" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
  "
               onclick="SugarWizard.changeScreen('locale',false);" id="next_tab_locale" />
    </div>
</div>
<!-- end of scenario block -->

<div id="locale" class="screen">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <div class="edit view">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <th align="left" scope="row" colspan="4"><h2><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_TITLE'),$_smarty_tpl);?>
</h2></th>
                </tr>
                <tr>
                    <td align="left" scope="row" colspan="4"><i><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_LOCALE_DESC'];?>
</i></td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row" width="200"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_DATE_FORMAT'),$_smarty_tpl);?>
: </td>
                    <td>
                        <?php echo smarty_function_html_options(array('name'=>'default_date_format','selected'=>$_smarty_tpl->tpl_vars['config']->value['default_date_format'],'options'=>$_smarty_tpl->tpl_vars['config']->value['date_formats']),$_smarty_tpl);?>

                    </td>
                    <td nowrap="nowrap" scope="row" width="200"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_TIME_FORMAT'),$_smarty_tpl);?>
: </td>
                    <td>
                        <?php echo smarty_function_html_options(array('name'=>'default_time_format','selected'=>$_smarty_tpl->tpl_vars['config']->value['default_time_format'],'options'=>$_smarty_tpl->tpl_vars['config']->value['time_formats']),$_smarty_tpl);?>

                    </td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_LANGUAGE'),$_smarty_tpl);?>
: </td>
                    <td>
                        <?php echo smarty_function_html_options(array('name'=>'default_language','selected'=>$_smarty_tpl->tpl_vars['config']->value['default_language'],'options'=>$_smarty_tpl->tpl_vars['LANGUAGES']->value),$_smarty_tpl);?>

                    </td>
                </tr>
                <tr>
                    <td colspan="4"><hr /></td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row" width="200"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_CURRENCY_NAME'),$_smarty_tpl);?>
: </td>
                    <td>
                        <input type='text' size='15' name='default_currency_name' value='<?php echo $_smarty_tpl->tpl_vars['config']->value['default_currency_name'];?>
' >
                    </td>
                    <td nowrap="nowrap" scope="row" width="200"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_CURRENCY_SYMBOL'),$_smarty_tpl);?>
: </td>
                    <td>
                        <input type='text' size='4' name='default_currency_symbol'  value='<?php echo $_smarty_tpl->tpl_vars['config']->value['default_currency_symbol'];?>
' >
                    </td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row" width="200"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_CURRENCY_ISO4217'),$_smarty_tpl);?>
: </td>
                    <td>
                        <input type='text' size='4' name='default_currency_iso4217' value='<?php echo $_smarty_tpl->tpl_vars['config']->value['default_currency_iso4217'];?>
'>
                    </td>
                    <td nowrap="nowrap" scope="row"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_NUMBER_GROUPING_SEP'),$_smarty_tpl);?>
: </td>
                    <td>
                        <input type='text' size='3' maxlength='1' name='default_number_grouping_seperator' value='<?php echo $_smarty_tpl->tpl_vars['config']->value['default_number_grouping_seperator'];?>
'>
                    </td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_DECIMAL_SEP'),$_smarty_tpl);?>
: </td>
                    <td>
                        <input type='text' size='3' maxlength='1' name='default_decimal_seperator'  value='<?php echo $_smarty_tpl->tpl_vars['config']->value['default_decimal_seperator'];?>
'>
                    </td>
                    <td nowrap="nowrap" scope="row"></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="4"><hr /></td>
                </tr>
                <tr>
                    <td nowrap="nowrap" scope="row" valign="top"><?php echo smarty_function_sugar_translate(array('module'=>'Administration','label'=>'LBL_LOCALE_DEFAULT_NAME_FORMAT'),$_smarty_tpl);?>
: </td>
                    <td>
                        <?php echo smarty_function_html_options(array('id'=>"default_locale_name_format",'name'=>"default_locale_name_format",'selected'=>$_smarty_tpl->tpl_vars['config']->value['default_locale_name_format'],'options'=>$_smarty_tpl->tpl_vars['NAMEFORMATS']->value),$_smarty_tpl);?>

                    </td>
                </tr>
            </table>
            </div>
        </td>
    </tr>
    </table>
    <div class="nav-buttons">
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
"
            class="button" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
  "
        <?php if ($_smarty_tpl->tpl_vars['silentInstall']->value) {?>
            onclick="SugarWizard.changeScreen('scenarios',true);" id="previous_tab_scenarios" />&nbsp;
        <?php } else { ?>
            onclick="SugarWizard.changeScreen('system',true);" id="previous_tab_system" />&nbsp;
        <?php }?>
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
"
            class="button primary" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_NEXT_BUTTON'];?>
  "
            onclick="SugarWizard.changeScreen('smtp',false); changeEmailScreenDisplay('<?php echo $_smarty_tpl->tpl_vars['mail_smtptype']->value;?>
'); document.getElementById('AdminWizard').mail_smtptype.value = 'gmail';" id="next_tab_smtp" />
    </div>
</div>

<div id="smtp" class="screen">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td>
        <div class="edit view">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <th align="left" scope="row" colspan="4">
                    <h2><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTP_SETTINGS'];?>
</h2>
                </th>
            </tr>
            <tr>
                <td align="left" scope="row" colspan="4"><i><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_SMTP_DESC'];?>
</i></td>
            </tr>
             <tr>
                <td align="left" scope="row" colspan="4"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_CHOOSE_EMAIL_PROVIDER'];?>
</td>
            </tr>
            <tr>
                <td colspan="4">
                    <input type="hidden" name="mail_sendtype" value="SMTP" />
                    <div id="smtpButtonGroup" class="yui-buttongroup">
                        <span id="gmail" class="yui-button yui-radio-button<?php if ($_smarty_tpl->tpl_vars['mail_smtptype']->value == 'gmail') {?> yui-button-checked<?php }?>">
                            <span class="first-child">
                                <button type="button" name="mail_smtptype" value="gmail">
                                    &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_SMTPTYPE_GMAIL'];?>
&nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </span>
                        </span>
                        <span id="yahoomail" class="yui-button yui-radio-button<?php if ($_smarty_tpl->tpl_vars['mail_smtptype']->value == 'yahoomail') {?> yui-button-checked<?php }?>">
                            <span class="first-child">
                                <button type="button" name="mail_smtptype" value="yahoomail">
                                    &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_SMTPTYPE_YAHOO'];?>
&nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </span>
                        </span>
                        <span id="exchange" class="yui-button yui-radio-button<?php if ($_smarty_tpl->tpl_vars['mail_smtptype']->value == 'exchange') {?> yui-button-checked<?php }?>">
                            <span class="first-child">
                                <button type="button" name="mail_smtptype" value="exchange">
                                    &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_SMTPTYPE_EXCHANGE'];?>
&nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </span>
                        </span>
                        <span id="other" class="yui-button yui-radio-button<?php if ($_smarty_tpl->tpl_vars['mail_smtptype']->value == 'other' || empty($_smarty_tpl->tpl_vars['mail_smtptype']->value)) {?> yui-button-checked<?php }?>">
                            <span class="first-child">
                                <button type="button" name="mail_smtptype" value="other">
                                    &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_SMTPTYPE_OTHER'];?>
&nbsp;&nbsp;&nbsp;&nbsp;
                                </button>
                            </span>
                        </span>
                    </div>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <div id="smtp_settings">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr id="mailsettings1">
                                <td width="20%" scope="row"><span id="mail_smtpserver_label"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPSERVER'];?>
</span> <span class="required" id="required_mail_smtpserver"></span></td>
                                <td width="20%" scope="row"><span id="mail_smtpserver_label"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPSERVER'];?>
</span> <span class="required" id="required_mail_smtpserver"></span></td>
                                <td width="30%" ><span><input type="text" id="mail_smtpserver" name="mail_smtpserver" tabindex="1" size="25" maxlength="255" value="<?php echo $_smarty_tpl->tpl_vars['mail_smtpserver']->value;?>
"></span></td>
                                <td width="20%" scope="row"><span id="mail_smtpport_label"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPPORT'];?>
</span></td>
                                <td width="30%" ><input type="text" id="mail_smtpport" name="mail_smtpport" tabindex="1" size="5" maxlength="5" value="<?php echo $_smarty_tpl->tpl_vars['mail_smtpport']->value;?>
"></td>
                            </tr>
                            <tr id="mailsettings2">
                                <td width="20%" scope="row"><span id='mail_smtpauth_req_label'><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPAUTH_REQ'];?>
</span></td>
                                <td width="30%">
                                    <input id='mail_smtpauth_req' name='mail_smtpauth_req' type="checkbox" class="checkbox" value="1" tabindex='1'
                                        onclick="notify_setrequired();" <?php echo $_smarty_tpl->tpl_vars['mail_smtpauth_req']->value;?>
>
                                </td>
                                <td width="20%" scope="row" nowrap="nowrap"><span id="mail_smtpssl_label"><?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_SMTP_SSL_OR_TLS'];?>
</span></td>
                                <td width="30%">
                                <select id="mail_smtpssl" name="mail_smtpssl" onchange="setDefaultSMTPPort()" tabindex="501"><?php echo $_smarty_tpl->tpl_vars['MAIL_SSL_OPTIONS']->value;?>
</select>
                                </td>
                            </tr>
                            <tr id="smtp_auth1">
                                <td width="20%" scope="row" nowrap="nowrap"><span id="mail_smtpuser_label"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPUSER'];?>
</span> <span class="required"></span></td>
                                <td width="30%" ><span><input type="text" id="mail_smtpuser" name="mail_smtpuser" size="25" maxlength="255" value="<?php echo $_smarty_tpl->tpl_vars['mail_smtpuser']->value;?>
" tabindex='1' ></span></td>
                                <td scope="row">&nbsp;</td>
                                <td >&nbsp;</td>
                            </tr>
                            <tr id="smtp_auth2">
                                <td width="20%" scope="row" nowrap="nowrap"><span id="mail_smtppass_label"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPPASS'];?>
</span> <span class="required"></span></td>
                                <td width="30%" ><span><input type="password" id="mail_smtppass" name="mail_smtppass" size="25" maxlength="255" value="<?php echo $_smarty_tpl->tpl_vars['mail_smtppass']->value;?>
" tabindex='1'></span></td>
                                <td scope="row">&nbsp;</td>
                                <td >&nbsp;</td>
                            </tr>
                            <tr>
                                <td width="20%" scope="row">
                                    <span id="notify_allow_default_outbound_label">
                                    <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_ALLOW_DEFAULT_SELECTION'];?>
&nbsp;
                                   <?php echo smarty_function_sugar_help(array('text'=>$_smarty_tpl->tpl_vars['MOD']->value['LBL_ALLOW_DEFAULT_SELECTION_HELP']),$_smarty_tpl);?>

                                    </span>
                                </td>
                                <td width="30%">
                                     <span>
                                     <input type="hidden" name="notify_allow_default_outbound" id="notify_allow_default_outbound_hidden_input" value="0">
                                     <input id='notify_allow_default_outbound' name='notify_allow_default_outbound' value="2" tabindex='1' class="checkbox" type="checkbox" <?php echo $_smarty_tpl->tpl_vars['notify_allow_default_outbound_on']->value;?>
>
                                     </span>
                                </td>                
                                <td scope="row">&nbsp;</td>
                                <td >&nbsp;</td>
                            </tr>                            
                            <tr>
                                <td width="50%" cellspan="2" scope="row" nowrap>
                                    <input title="<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_CLEAR_BUTTON_TITLE'];?>
"
                                        class="button" type="button" name="btn_clear" accesskey="<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_CLEAR_BUTTON_KEY'];?>
" value="<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_CLEAR_BUTTON_LABEL'];?>
"
                                        onclick="clearEmailFields();" />&nbsp;                                    
                                    <input type="button" class="button" value="<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_TEST_OUTBOUND_SETTINGS'];?>
" 
                                        onclick="testOutboundSettingsDialog();">&nbsp;
                                </td>
                                <td scope="row">&nbsp;</td>
                                <td >&nbsp;</td>
                            </tr>
                        </table>
                     </div>
                </td>
            </tr>       
        </table>
        </div>
    </td>
    </table>
    <div class="nav-buttons">
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
"
            class="button" type="button" name="next_tab1" value="  <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_BACK_BUTTON'];?>
  "
            onclick="SugarWizard.changeScreen('locale',true);" id="previous_tab_locale" />&nbsp;
        <input title="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_CONTINUE_BUTTON'];?>
" class="button primary"
            onclick="if(adjustEmailSettings())this.form.submit();" type="button" name="continue" value="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_WIZARD_CONTINUE_BUTTON'];?>
" id="next_tab_continue" />&nbsp;
    </div>
</div>

</div>

</div>

<?php echo '<script'; ?>
>
addToValidate('ConfigureSettings', 'system_name', 'varchar', true,'System Name' );
<?php echo '</script'; ?>
>
</form>

<div id='upload_panel' style="display:none">
    <form id="upload_form" name="upload_form" method="POST" action='index.php' enctype="multipart/form-data">
        <input type="file" id="my_file_company" name="file_1" size="20" onchange="uploadCheck(false)"/>
        <?php echo smarty_function_sugar_getimage(array('name'=>"sqsWait",'ext'=>".gif",'alt'=>$_smarty_tpl->tpl_vars['mod_strings']->value['LBL_LOADING'],'other_attributes'=>'id="loading_img_company" style="display:none" '),$_smarty_tpl);?>

    </form>
</div>

<div id="testOutboundDialog" class="yui-hidden">
    <div id="testOutbound">
        <form>
        <table width="100%" border="0" cellspacing="0" cellpadding="0" class="edit view">
            <tr>
                <td scope="row">
                    <?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR'];?>
 
                    <span class="required">
                    </span>
                </td>
                <td>
                    <input type="text" id="outboundtest_from_address" name="outboundtest_from_address" size="35" maxlength="64" value="">
                </td>
            </tr>
            <tr>
                <td scope="row" colspan="2">
                    <input type="button" class="button" value="   <?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_SEND'];?>
   " onclick="javascript:sendTestEmail();">&nbsp;
                    <input type="button" class="button" value="   <?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_CANCEL_BUTTON_LABEL'];?>
   " onclick="javascript:EmailMan.testOutboundDialog.hide();">&nbsp;
                </td>
            </tr>
        </table>
        </form>
    </div>
</div>


<?php echo '<script'; ?>
 type='text/javascript'>
<!--
var SugarWizard = new function()
{
    this.currentScreen = 'welcome';
    
    this.handleKeyStroke = function(e)
    {
        // get the key pressed
        var key;
        if (window.event) {
            key = window.event.keyCode;
        }
        else if(e.which) {
            key = e.which
        }
        
        switch(key) {
        case 13:
            primaryButton = YAHOO.util.Selector.query('input.primary',SugarWizard.currentScreen,true);
            primaryButton.click();
            break;
        }
    }
    
    this.changeScreen = function(screen,skipCheck)
    {
        if ( !skipCheck ) {
            clear_all_errors();
            var form = document.getElementById('AdminWizard');
            var isError = false;
            
            switch(this.currentScreen) {
            case 'smtp':
                smtp_type = document.getElementById('AdminWizard').mail_smtptype.value;
                smtp_server_required = smtp_type == 'exchange' || smtp_type == 'other' ? true : false;
            
                if(document.getElementById('mail_smtpuser').value != '' ||
                   document.getElementById('mail_smtppass').value != '' ||
                   document.getElementById('notify_allow_default_outbound').checked ||
                   (smtp_server_required &&  document.getElementById('mail_smtpserver').value != '') 
                   ) {
                       
                        if ( document.getElementById('mail_smtpserver').value == '' ) {
                            add_error_style('AdminWizard',form.mail_smtpserver.name,
                                '<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_MISSING_REQUIRED_FIELDS'];?>
 <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPSERVER'];?>
' );
                            isError = true;
                        }
                        if ( document.getElementById('mail_smtpauth_req').checked 
                                && document.getElementById('mail_smtpuser').value == '' ) {
                            add_error_style('AdminWizard',form.mail_smtpuser.name,
                                '<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_MISSING_REQUIRED_FIELDS'];?>
 <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPUSER'];?>
' );
                            isError = true;
                        }
                        
                        if ( document.getElementById('mail_smtpauth_req').checked 
                                && document.getElementById('mail_smtppass').value == '' ) {
                            add_error_style('AdminWizard',form.mail_smtppass.name,
                                '<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_MISSING_REQUIRED_FIELDS'];?>
 <?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPPASS'];?>
' );
                            isError = true;
                        }                       
                }
                break;
            default:
                document.getElementById('upload_panel').style.display="none";
            }
            if (isError == true)
                return false;
        }
        
        document.getElementById(this.currentScreen).style.display = 'none';
        document.getElementById(screen).style.display = 'block';
        
        this.currentScreen = screen;
        
        switch(screen) {
        case 'system':
            document.getElementById('upload_panel').style.display="inline";
            document.getElementById('upload_panel').style.position="absolute";
            YAHOO.util.Dom.setX('upload_panel', YAHOO.util.Dom.getX('container_upload'));
            YAHOO.util.Dom.setY('upload_panel', YAHOO.util.Dom.getY('container_upload')-10);
            break;
        case 'smtp':
            if ( !SUGAR.smtpButtonGroup ) {
                SUGAR.smtpButtonGroup = new YAHOO.widget.ButtonGroup("smtpButtonGroup");
                SUGAR.smtpButtonGroup.subscribe('checkedButtonChange', function(e)
                {
                    changeEmailScreenDisplay(e.newValue.get('value'));
                    document.getElementById('smtp_settings').style.display = '';
                    document.getElementById('AdminWizard').mail_smtptype.value = e.newValue.get('value');
                });
                YAHOO.widget.Button.addHiddenFieldsToForm(document.getElementById('AdminWizard'));
            }
            break;
        default:
            document.getElementById('upload_panel').style.display="none";
        }
    }
} 
SugarWizard.changeScreen('<?php echo $_smarty_tpl->tpl_vars['START_PAGE']->value;?>
');
document.onkeypress = SugarWizard.handleKeyStroke;

function adjustEmailSettings(){
    var server = document.getElementById('mail_smtpserver'),
        user = document.getElementById('mail_smtpuser'),
        pass = document.getElementById('mail_smtppass'),
        port = document.getElementById('mail_smtpport');
    if( !server.value || !port.value)
    {
            server.value = ""; 
            user.value = ""; 
            pass.value = ""; 
            port.value = "";
            return true;
    } else {
        if (validate['AdminWizard'])
        {
            removeFromValidate('AdminWizard', 'mail_smtpserver');
            removeFromValidate('AdminWizard', 'mail_smtpuser');
            removeFromValidate('AdminWizard', 'mail_smtppass');
            removeFromValidate('AdminWizard', 'mail_smtpport');
        }
        if (server.value == "smtp.gmail.com" && !isValidEmail(user.value)) {
            addToValidate("AdminWizard", 'mail_smtpuser', 'email', false, 
              SUGAR.language.get('Configurator','LBL_GMAIL_SMTPUSER'));
        }
        else if (server.value == "smtp.mail.yahoo.com" && !isValidEmail(user.value)) {
            addToValidate("AdminWizard", 'mail_smtpuser', 'email', false, 
              SUGAR.language.get('Configurator','LBL_YAHOOMAIL_SMTPUSER'));
        }
        addToValidateMoreThan("AdminWizard", 'mail_smtpport', 'int', false, 
              document.getElementById("mail_smtpport_label").innerHTML, 1);
        return check_form("AdminWizard");
    }
}

function clearEmailFields() { 
    document.getElementById('AdminWizard').mail_smtpuser.value = '';
    document.getElementById('AdminWizard').mail_smtppass.value = '';
    document.getElementById('notify_allow_default_outbound').checked = false;
    changeEmailScreenDisplay(document.getElementById('AdminWizard').mail_smtptype.value);
}

function changeEmailScreenDisplay(smtptype)
{
    document.getElementById("mail_smtpserver").value = '';
    document.getElementById("mail_smtpport").value = '25';
    document.getElementById("mail_smtpauth_req").checked = true;
    document.getElementById("mailsettings1").style.display = '';
    document.getElementById("mailsettings2").style.display = '';
    document.getElementById("mail_smtppass_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPPASS'];?>
';
    document.getElementById("mail_smtpport_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPPORT'];?>
';
    document.getElementById("mail_smtpserver_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPSERVER'];?>
';
    document.getElementById("mail_smtpuser_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_MAIL_SMTPUSER'];?>
';
    
    switch (smtptype) {
    case "yahoomail":
        document.getElementById("mail_smtpserver").value = 'smtp.mail.yahoo.com';
        document.getElementById("mail_smtpport").value = '465';
        document.getElementById("mail_smtpauth_req").checked = true;
        var ssl = document.getElementById("mail_smtpssl");
        for(var j=0;j<ssl.options.length;j++) {
            if(ssl.options[j].text == 'SSL') {
                ssl.options[j].selected = true;
                break;
            }
        }
        document.getElementById("mailsettings1").style.display = 'none';
        document.getElementById("mailsettings2").style.display = 'none';
        document.getElementById("mail_smtppass_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_YAHOOMAIL_SMTPPASS'];?>
';
        document.getElementById("mail_smtpuser_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_YAHOOMAIL_SMTPUSER'];?>
';
        break;
    case "gmail":
        if(document.getElementById("mail_smtpserver").value == "" || document.getElementById("mail_smtpserver").value == 'smtp.mail.yahoo.com') {
            document.getElementById("mail_smtpserver").value = 'smtp.gmail.com';
            document.getElementById("mail_smtpport").value = '587';
            document.getElementById("mail_smtpauth_req").checked = true;
            var ssl = document.getElementById("mail_smtpssl");
            for(var j=0;j<ssl.options.length;j++) {
                if(ssl.options[j].text == 'TLS') {
                    ssl.options[j].selected = true;
                    break;
                }
            }
        }
        //document.getElementById("mailsettings1").style.display = 'none';
        //document.getElementById("mailsettings2").style.display = 'none';
        document.getElementById("mail_smtppass_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_GMAIL_SMTPPASS'];?>
';
        document.getElementById("mail_smtpuser_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_GMAIL_SMTPUSER'];?>
';
        break;
    case "exchange":
        document.getElementById("mail_smtpserver").value = '';
        document.getElementById("mail_smtpport").value = '25';
        document.getElementById("mail_smtpauth_req").checked = true;
        document.getElementById("mailsettings1").style.display = '';
        document.getElementById("mailsettings2").style.display = '';
        document.getElementById("mail_smtppass_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_EXCHANGE_SMTPPASS'];?>
';
        document.getElementById("mail_smtpport_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_EXCHANGE_SMTPPORT'];?>
';
        document.getElementById("mail_smtpserver_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_EXCHANGE_SMTPSERVER'];?>
';
        document.getElementById("mail_smtpuser_label").innerHTML = '<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_EXCHANGE_SMTPUSER'];?>
';
        break;
    }
    notify_setrequired();
    setDefaultSMTPPort();
}
//changeEmailScreenDisplay("<?php echo $_smarty_tpl->tpl_vars['mail_smtptype']->value;?>
");

function uploadCheck(quotes){
    //AJAX call for checking the file size and comparing with php.ini settings.
    var callback = {
        upload:function(r) {
            eval("var file_type = " + r.responseText);
            var forQuotes = file_type['forQuotes'];
            document.getElementById('loading_img_'+forQuotes).style.display="none";
            switch(file_type['data']){
                case 'other':
                    alert(SUGAR.language.get('Configurator','LBL_ALERT_JPG_IMAGE'));
                    document.getElementById('my_file_' + forQuotes).value='';
                    break;
                case 'size':
                    alert(SUGAR.language.get('Configurator','LBL_ALERT_SIZE_RATIO'));
                    document.getElementById(forQuotes + "_logo").value=file_type['path'];
                    document.getElementById(forQuotes + "_logo_image").src=file_type['path'];
                    break;
                case 'file_error':
                    alert(SUGAR.language.get('Configurator','ERR_ALERT_FILE_UPLOAD'));
                    document.getElementById('my_file_' + forQuotes).value='';
                    break;
                //File good
                case 'ok':
                    document.getElementById(forQuotes + "_logo").value=file_type['path'];
                    document.getElementById(forQuotes + "_logo_image").src=file_type['path'];
                    break;
                //error in getimagesize because unsupported type
                default:
                   alert(SUGAR.language.get('Configurator','LBL_ALERT_TYPE_IMAGE'));
                   document.getElementById('my_file_' + forQuotes).value='';
            }
        },
        failure:function(r){
            alert(SUGAR.language.get('app_strings','LBL_AJAX_FAILURE'));
        }
    }
    document.getElementById("company_logo").value='';
    document.getElementById('loading_img_company').style.display="inline";
    var file_name = document.getElementById('my_file_company').value;
    postData = '&entryPoint=UploadFileCheck&forQuotes=false';
    YAHOO.util.Connect.setForm(document.getElementById('upload_form'), true,true);
    if(file_name){
        if(postData.substring(0,1) == '&'){
            postData=postData.substring(1);
        }
        YAHOO.util.Connect.asyncRequest('POST', 'index.php', callback, postData);
    }
}

var urlStandard = 'sugar_body_only=true&to_pdf=true&module=Emails&action=EmailUIAjax';
UA = YAHOO.env.ua;

EmailMan = {};

function testOutboundSettings() {
    var errorMessage = '';
    var isError = false;
    var fromAddress = document.getElementById("outboundtest_from_address").value;
    var errorMessage = '';
    var isError = false;
    var smtpServer = document.getElementById('mail_smtpserver').value;
    var smtpPort = document.getElementById('mail_smtpport').value;
    var smtpssl  = document.getElementById('mail_smtpssl').value;
    var mailsmtpauthreq = document.getElementById('mail_smtpauth_req');
    if(trim(smtpServer) == '') {
        isError = true;
        errorMessage += "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_ACCOUNTS_SMTPSERVER'];?>
" + "<br/>";
    }
    if(trim(smtpPort) == '') {
        isError = true;
        errorMessage += "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_ACCOUNTS_SMTPPORT'];?>
" + "<br/>";
    }
    if(mailsmtpauthreq.checked) {
        if(trim(document.getElementById('mail_smtpuser').value) == '') {
            isError = true;
            errorMessage += "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_ACCOUNTS_SMTPUSER'];?>
" + "<br/>";
        }
        if(trim(document.getElementById('mail_smtppass').value) == '') {
            isError = true;
            errorMessage += "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_ACCOUNTS_SMTPPASS'];?>
" + "<br/>";
        }                
    }
    if(isError) {
        overlay("<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_MISSING_REQUIRED_FIELDS'];?>
", errorMessage, 'alert');
        return false;    
    } 
    
    testOutboundSettingsDialog();
        
}

function sendTestEmail()
{
    var fromAddress = document.getElementById("outboundtest_from_address").value;
    
    if (trim(fromAddress) == "") 
    {
        overlay("<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_MISSING_REQUIRED_FIELDS'];?>
", "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR'];?>
", 'alert');
        return;
    }
    else if (!isValidEmail(fromAddress)) {
        overlay("<?php echo $_smarty_tpl->tpl_vars['APP']->value['ERR_INVALID_REQUIRED_FIELDS'];?>
", "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_SETTINGS_FROM_TO_EMAIL_ADDR'];?>
", 'alert');
        return;
    }
    
    //Hide the email address window and show a message notifying the user that the test email is being sent.
    EmailMan.testOutboundDialog.hide();
    overlay("<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_PERFORMING_TASK'];?>
", "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_ONE_MOMENT'];?>
", 'alert');
    
    var callbackOutboundTest = {
        success : function(o) {
            hideOverlay();
            overlay("<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_TEST_OUTBOUND_SETTINGS'];?>
", "<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_TEST_NOTIFICATION_SENT'];?>
", 'alert');
        }
    };    
    var smtpServer = document.getElementById('mail_smtpserver').value;
    var smtpPort = document.getElementById('mail_smtpport').value;
    var smtpssl  = document.getElementById('mail_smtpssl').value;
    var mailsmtpauthreq = document.getElementById('mail_smtpauth_req');
    var mail_sendtype = 'SMTP'; 
    var postDataString = 'mail_sendtype=' + mail_sendtype + '&mail_smtpserver=' + smtpServer + "&mail_smtpport=" + smtpPort + "&mail_smtpssl=" + smtpssl + "&mail_smtpauth_req=" + mailsmtpauthreq.checked + "&mail_smtpuser=" + trim(document.getElementById('mail_smtpuser').value) + "&mail_smtppass=" + trim(document.getElementById('mail_smtppass').value) + "&outboundtest_from_address=" + fromAddress;
    YAHOO.util.Connect.asyncRequest("POST", "index.php?action=EmailUIAjax&module=Emails&emailUIAction=testOutbound&to_pdf=true&sugar_body_only=true", callbackOutboundTest, postDataString);
}
function testOutboundSettingsDialog() {
        // lazy load dialogue
        if(!EmailMan.testOutboundDialog) {
            EmailMan.testOutboundDialog = new YAHOO.widget.Dialog("testOutboundDialog", {
                modal:true,
                visible:true,
                fixedcenter:true,
                constraintoviewport: true,
                width   : 600,
                shadow  : false
            });
            EmailMan.testOutboundDialog.setHeader("<?php echo $_smarty_tpl->tpl_vars['APP']->value['LBL_EMAIL_TEST_OUTBOUND_SETTINGS'];?>
");
            YAHOO.util.Dom.removeClass("testOutboundDialog", "yui-hidden");
        } // end lazy load
        
        EmailMan.testOutboundDialog.render();
        EmailMan.testOutboundDialog.show();
} // fn

function overlay(reqtitle, body, type) {
    var config = { };
    config.type = type;
    config.title = reqtitle;
    config.msg = body;
    YAHOO.SUGAR.MessageBox.show(config);
}

function hideOverlay() {
    YAHOO.SUGAR.MessageBox.hide();
}

function notify_setrequired() {
    document.getElementById("smtp_auth1").style.display = (document.getElementById('mail_smtpauth_req').checked) ? "" : "none";
    document.getElementById("smtp_auth1").style.visibility = (document.getElementById('mail_smtpauth_req').checked) ? "visible" : "hidden";
    document.getElementById("smtp_auth2").style.display = (document.getElementById('mail_smtpauth_req').checked) ? "" : "none";
    document.getElementById("smtp_auth2").style.visibility = (document.getElementById('mail_smtpauth_req').checked) ? "visible" : "hidden";
    return true;
}
notify_setrequired();

function setDefaultSMTPPort() 
{
    useSSLPort = !document.getElementById("mail_smtpssl").options[0].selected;
    
    if ( useSSLPort && document.getElementById("mail_smtpport").value == '25' ) {
        document.getElementById("mail_smtpport").value = '465';
    }
    if ( !useSSLPort && document.getElementById("mail_smtpport").value == '465' ) {
        document.getElementById("mail_smtpport").value = '25';
    }
        
}

<?php echo $_smarty_tpl->tpl_vars['getNameJs']->value;?>

-->
<?php echo '</script'; ?>
>
<?php }
}
