<?php
require_once '../PHPExcel/PHPExcel.php';
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();
$objPHPExcel->getActiveSheet()->setTitle('Category');

// Create a new worksheet, after the default sheet
$objPHPExcel->createSheet();

// Add some data to the second sheet, resembling some different data types
$objPHPExcel->setActiveSheetIndex(1);
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Sr.No.');
$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Category');

$n=2;
include('../config/database_connection.php');
$query = "SELECT id,name,deactivate  FROM mst_category";

$statement = $connect->prepare($query);

$statement->execute();

$result = $statement->fetchAll();
$n=2;
$i=1;
foreach($result as $row)
{
	//print_r($row);
 $objPHPExcel->getActiveSheet()->setCellValue('A'.$n, $i);
 $objPHPExcel->getActiveSheet()->setCellValue('B'.$n, $row['name']);
$n++;
$i++;
}  

function cellColor($cells,$color){
    global $objPHPExcel;

    $objPHPExcel->getActiveSheet()->getStyle($cells)->getFill()->applyFromArray(array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
             'rgb' => $color
        )
    ));
}

cellColor('A1', 'B0C4DE');
cellColor('B1', 'B0C4DE');
$styleArray = array(
    'font'  => array(
        'bold'  => true,
        'color' => array('rgb' => '000000')
    ));
$objPHPExcel->getActiveSheet()->getStyle('A1')->applyFromArray($styleArray);
$objPHPExcel->getActiveSheet()->getStyle('B1')->applyFromArray($styleArray);
header('Content-Type: application/vnd.ms-excel'); 
header('Content-Disposition: attachment;filename="results.xls"'); 
header('Cache-Control: max-age=0'); 
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5'); 
$objWriter->save('php://output');  
?>