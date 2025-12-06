<?php
    
    include_once("include/connClass.php");
    $db = new Database();
    $con = $db->getConnection();
    
    $lclDate1 = date("Y-m-d", strtotime($_POST["txtDate1"]));
    $lclDate2 = date("Y-m-d",strtotime("+1 day", strtotime($_POST["txtDate2"])));

    $filename = "Purchase Summary FROM ".$_POST["txtDate1"]. " to " .$_POST["txtDate2"];

    $lclQuery = "SELECT * FROM purchase_table WHERE pt_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY pt_id ASC";
    $lclResult = $con->query($lclQuery);
    $sep = "\t";
    $lclBasicAmt = 0;
    $lclCGST = 0;
    $lclSGST = 0;
    $lclIGST = 0;
    $lclTotalAmt = 0;

    echo "Purchase Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep."CGST".$sep."SGST".$sep."IGST".$sep."Total".$sep."GST Rate"."\n";

    while($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {

        $lclDateConvert = date("d/m/Y", strtotime($row["pt_date"]));
        	$lclBasicAmt += $row['pt_basic_amt'];
            $lclCGST += $row['pt_cgst'];
            $lclSGST += $row['pt_sgst'];
            $lclIGST += $row['pt_igst'];
            $lclTotalAmt += $row['pt_subtotal'];
            
            echo $lclDateConvert.$sep.$row['pt_invoice_no'].$sep.$row['pt_supplier'].$sep.$row['pt_gstin'].$sep.$row['pt_basic_amt'].$sep.$row['pt_cgst'].$sep.$row['pt_sgst'].$sep.$row['pt_igst'].$sep.$row['pt_subtotal'].$sep.$row['pt_gst']."\n";
            
	    	}

	    	echo "\n\n";
            echo  "Total".$sep.$sep.$sep.$sep. $lclBasicAmt.$sep.$lclCGST.$sep.$lclSGST.$sep.$lclIGST.$sep.$lclTotalAmt.$sep."\n";
	    	header("Content-Type: application/xls");
            header("Content-Disposition: attachment; filename=$filename.xls");
            header("Pragma: no-cache");
            header("Expires: 0");

?>