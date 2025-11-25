<?php

$data = file_get_contents('php://input');
$parseData = json_decode($data,true);
 
$lead = BeanFactory::newBean('Leads');
$lead->last_name = $parseData['name'];
$lead->phone_mobile = $parseData['mobile'];
$lead->primary_address_street = $parseData['address'];
$lead->save();
echo "Lead created " . $lead->id . "<br>";

$accountBeans = BeanFactory::getBean('Accounts');
// echo '<pre>';
// print_r($accountBeans->get_full_list());
// echo '</pre>';

$records = $accountBeans->get_full_list();
echo '<pre>';
foreach($records as $record){
    echo '<br>';
    print_r($record->name);
    // echo '</pre>';
}

