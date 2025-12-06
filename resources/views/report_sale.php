<?php

    include_once("include/connClass.php");
    $db = new Database();
    $con = $db->getConnection();

    $lclDate1 = date("Y-m-d", strtotime($_POST["txtDate1"]));
    $lclDate2 = date("Y-m-d",strtotime("+1 day", strtotime($_POST["txtDate2"])));

    $filename = "Sale Summary FROM ".$_POST["txtDate1"]. " to " .$_POST["txtDate2"];

    $lclQuery = "SELECT * FROM sale_table WHERE st_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY st_id ASC";
    $lclResult = $con->query($lclQuery);
     $sep = "\t";
     $lclBasecAmt = 0;
     $lclCGST = 0;
     $lclSGST = 0;
     $lclIGST = 0;
     $lclTotalAmt = 0;

    echo "Sale Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep. "CGST".$sep."SGST".$sep."IGST".$sep."Total".$sep."GST Rate"."\n";

    while($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {

            $lclTotalWithGST = $row['st_amount'] + $row['st_cgst'] + $row['st_sgst'] + $row['st_igst'];
            $lclDateConvert = date("d/m/Y", strtotime($row["st_date"]));
            $lclBasecAmt += $row['st_amount'];
            $lclCGST += $row['st_cgst'];
            $lclSGST += $row['st_sgst'];
            $lclIGST += $row['st_igst'];
            $lclTotalAmt += $row['st_amount'] + $row['st_cgst'] + $row['st_sgst'] + $row['st_igst'];

            echo $lclDateConvert.$sep.$row['st_sale_no'].$sep.$row['st_cus_name'].$sep.$row['st_gstin'].$sep.$row['st_amount'].$sep.$row['st_cgst'].$sep.$row['st_sgst'].$sep.$row['st_igst'].$sep.$lclTotalWithGST.$sep.$row['st_gst_rate']."\n";


            
	    }

            echo "\n\n";
            echo  "Total".$sep.$sep.$sep.$sep. $lclBasecAmt.$sep.$lclCGST.$sep.$lclSGST.$sep.$lclIGST.$sep.$lclTotalAmt.$sep."\n";

	    	    header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=$filename.xls");
            header("Pragma: no-cache");
            header("Expires: 0");
?>