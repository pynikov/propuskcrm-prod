<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/core/helpers.php';
$rows=[];
function check(string $name,bool $pass): void{global $rows;$rows[]=['test'=>$name,'pass'=>$pass];}
foreach(['ascii'=>str_repeat('A',65535),'cyrillic'=>str_repeat('Я',32767).'A','emoji'=>str_repeat('🧪',16383).'ABC','three_byte'=>str_repeat('€',21845)] as $kind=>$value){
    check('text_exact_'.$kind,business_text_error($value,'Поле')===null);
    check('text_over_'.$kind,business_text_error($value.'A','Поле')!==null);
}
check('varchar_unicode_exact',business_text_error('ЯЯЯ','Поле',3)===null);
check('varchar_unicode_over',business_text_error('ЯЯЯЯ','Поле',3)!==null);
check('varchar_supplementary_exact',business_text_error('🧪🧪🧪','Поле',3)===null);
check('nul_rejected',business_text_error("A\0B",'Поле')!==null);
check('invalid_utf8_rejected',business_text_error("\xff",'Поле')!==null);
check('overlong_utf8_rejected',business_text_error("\xc0\xaf",'Поле')!==null);
check('nested_input_rejected',business_text_error(['unexpected'],'Поле')!==null);
check('optional_null_allowed',business_text_error(null,'Поле')===null);
$_SESSION=[];request_form_remember('test',['safe'=>'Точный текст 🧪','bad'=>"A\0B\xff",'visitors'=>['comment'=>["X\0Y"]]]);$restored=request_form_restore('test');
check('valid_old_input_exact',$restored['safe']==='Точный текст 🧪');
check('invalid_old_input_safe',mb_check_encoding($restored['bad'],'UTF-8')&&!str_contains($restored['bad'],"\0")&&str_starts_with($restored['bad'],'AB'));
check('nested_old_input_safe',$restored['visitors']['comment'][0]==='XY');
check('old_input_consumed',request_form_restore('test')===null);
$failed=count(array_filter($rows,fn($row)=>!$row['pass']));echo json_encode(['tests'=>count($rows),'passed'=>count($rows)-$failed,'failed'=>$failed,'results'=>$rows],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;exit($failed?1:0);
