<?php
    
    include_once("include/connClass.php");
    $db = new Database();
    $con = $db->getConnection();
    
    $lclDate1 = date("Y-m-d", strtotime($_POST["txtDate1"]));
    $lclDate2 = date("Y-m-d", strtotime("+1 day", strtotime($_POST["txtDate2"])));

    $filename = "Sale Tally FROM ".$_POST["txtDate1"]. " to " .$_POST["txtDate2"];
    $lclDateFormat1 = date("d-M-Y", strtotime($_POST["txtDate1"]));
    $lclDateFormat2 = date("d-M-Y", strtotime($_POST["txtDate2"]));

    $lclQuery = "SELECT * FROM sale_table WHERE st_date BETWEEN '$lclDate1' and '$lclDate2' AND st_status = 0 ORDER BY st_id ASC";
    $lclResult = $con->query($lclQuery);
    $sep = "\t";
    $lclBasicAmt = 0;
    $lclCGST = 0;
    $lclSGST = 0;
    $lclIGST = 0;
    $lclTotalAmt = 0;
    $lclTotalAmt1 = 0;
    $lcl28GSTTotal = 0;
    $lcl18GSTTotal = 0;
    $lcl12GSTTotal = 0;
    $lcl5GSTTotal = 0;
    $lcl0GSTTotal = 0;

    $lcl28CGSTTotal = 0;
    $lcl18CGSTTotal = 0;
    $lcl12CGSTTotal = 0;
    $lcl5CGSTTotal = 0;
    $lcl0CGSTTotal = 0;

    $lcl28SGSTTotal = 0;
    $lcl18SGSTTotal = 0;
    $lcl12SGSTTotal = 0;
    $lcl5SGSTTotal = 0;
    $lcl0SGSTTotal = 0;

    $lcl28IGSTTotal = 0;
    $lcl18IGSTTotal = 0;
    $lcl12IGSTTotal = 0;
    $lcl5IGSTTotal = 0;
    $lcl0IGSTTotal = 0;

    $lcl28GSTBasic = 0;
    $lcl18GSTBasic = 0;
    $lcl12GSTBasic = 0;
    $lcl5GSTBasic = 0;
    $lcl0GSTBasic = 0;


    echo "Company Name"."\n";
    echo "Address"."\n";
    echo "Address"."\n";
    echo "BELAGAVI"."\n";
    echo "Sale Register"."\n";
    echo $lclDateFormat1." to ".$lclDateFormat2."\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Particulars" .$sep. "Consignee/Buyer  " .$sep. "Voucher Type". $sep. "Voucher Ref. No.".$sep."GSTIN/UIN".$sep."Value".$sep."Addl. Cost".$sep."Gross Total".$sep."SALE 28 OMS".$sep."IGST 28".$sep."Sales 28%".$sep."CGST 28".$sep."SGST 28".$sep."SALE 18 OMS".$sep."IGST 18".$sep."Sales 18%".$sep."CGST 18".$sep."SGST 18".$sep."SALE 12 OMS".$sep."IGST 12".$sep."Sales 12%".$sep."CGST 12".$sep."SGST 12".$sep."SALE 5 OMS".$sep."IGST 5".$sep."Sale 5%".$sep."CGST 5".$sep."SGST 5".$sep."SALE 0 OMS".$sep."IGST 0".$sep."SALE 0%".$sep."CGST 0".$sep."SGST 0"."\n";

    while($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {

        $lclDateConvert = date("d-M-Y", strtotime($row["st_date"]));
        $lclBasicAmt += $row['st_amount'];
        $lclCGST += $row['st_cgst'];
        $lclSGST += $row['st_sgst'];
        $lclIGST += $row['st_igst'];
        $lclTotalAmt += $row['st_amount'] + $row['st_cgst'] + $row['st_sgst'] + $row['st_igst'];
        $lclTotalAmt1 = $row['st_amount'] + $row['st_cgst'] + $row['st_sgst'] + $row['st_igst'];

        $lcl0GST = "";
        $lcl5GST = "";
        $lcl12GST = "";
        $lcl18GST = "";
        $lcl28GST = "";

        if($row['st_gst_rate'] == "28.00") {

            if($row['st_cgst'] > 0) {
                $lcl28GSTBasic += $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl28IGSTBasic = $row['st_amount'];
            }

            
        } else if($row['st_gst_rate'] == '18.00') {
            if($row['st_cgst'] > 0) {
                $lcl18GSTBasic += $row['st_amount'];
            }

        } else if($row['st_gst_rate'] == '12.00') {

            if($row['st_cgst'] > 0) {
                $lcl12GSTBasic += $row['st_amount'];
            }

        } else if($row['st_gst_rate'] == '5.00') {

            if($row['st_cgst'] > 0) {
                $lcl5GSTBasic += $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '0.00') {

            if($row['st_cgst'] > 0) {
                $lcl0GSTBasic += $row['st_amount'];
            }

        }

        if($row['st_gst_rate'] == "28.00") {

            if($row['st_igst'] > 0) {
                $lcl28GSTTotal += $row['st_amount'];
            }

        } else if($row['st_gst_rate'] == '18.00') {

            if($row['st_igst'] > 0) {
                $lcl18GSTTotal += $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '12.00') {

            if($row['st_igst'] > 0) {
                $lcl12GSTTotal += $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '5.00') {

            if($row['st_igst'] > 0) {
                $lcl5GSTTotal += $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '0.00') {

            if($row['st_igst'] > 0) {
                $lcl0GSTTotal += $row['st_amount'];
            }
        }

        $lcl28CGST = "";
        $lcl28SGST = "";
        $lcl28IGST = "";
        $lcl18CGST = "";
        $lcl18SGST = "";
        $lcl18IGST = "";
        $lcl12CGST = "";
        $lcl12SGST = "";
        $lcl12IGST = "";
        $lcl5CGST = "";
        $lcl5SGST = "";
        $lcl5IGST = "";
        $lcl0CGST = "";
        $lcl0SGST = "";
        $lcl0IGST = "";

        $lcl28CSGST = "";
        $lcl28IGSTBasic = "";

        $lcl18CSGST = "";
        $lcl18IGSTBasic = "";

        $lcl12CSGST = "";
        $lcl12IGSTBasic = "";

        $lcl5CSGST = "";
        $lcl5IGSTBasic = "";

        $lcl0CSGST = "";
        $lcl0IGSTBasic = "";


            
        if($row['st_gst_rate'] == "28.00") {
            $lcl28CGST = $row['st_cgst'];
            $lcl28SGST = $row['st_sgst'];
            $lcl28IGST = $row['st_igst'];

            if($row['st_cgst'] > 0) {
                $lcl28CSGST = $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl28IGSTBasic = $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '18.00') {
            $lcl18CGST = $row['st_cgst'];
            $lcl18SGST = $row['st_sgst'];
            $lcl18IGST = $row['st_igst'];

            if($row['st_cgst'] > 0) {
                $lcl18CSGST = $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl18IGSTBasic = $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '12.00') {
            $lcl12CGST = $row['st_cgst'];
            $lcl12SGST = $row['st_sgst'];
            $lcl12IGST = $row['st_igst'];

            if($row['st_cgst'] > 0) {
                $lcl12CSGST = $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl12IGSTBasic = $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '5.00') {
            $lcl5CGST = $row['st_cgst'];
            $lcl5SGST = $row['st_sgst'];
            $lcl5IGST = $row['st_igst'];

            if($row['st_cgst'] > 0) {
                $lcl5CSGST = $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl5IGSTBasic = $row['st_amount'];
            }
        } else if($row['st_gst_rate'] == '0.00') {
            $lcl0CGST = $row['st_cgst'];
            $lcl0SGST = $row['st_sgst'];
            $lcl0IGST = $row['st_igst'];

            if($row['st_cgst'] > 0) {
                $lcl0CSGST = $row['st_amount'];
            }

            if($row['st_igst'] > 0) {

                $lcl0IGSTBasic = $row['st_amount'];
            }
        }


        if($row['st_gst_rate'] == "28.00") {
            $lcl28CGSTTotal += $row['st_cgst'];
            $lcl28SGSTTotal += $row['st_sgst'];
            $lcl28IGSTTotal += $row['st_igst'];
        } else if($row['st_gst_rate'] == '18.00') {
            $lcl18CGSTTotal += $row['st_cgst'];
            $lcl18SGSTTotal += $row['st_sgst'];
            $lcl18IGSTTotal += $row['st_igst'];
        } else if($row['st_gst_rate'] == '12.00') {
            $lcl12CGSTTotal += $row['st_cgst'];
            $lcl12SGSTTotal += $row['st_sgst'];
            $lcl12IGSTTotal += $row['st_igst'];
        } else if($row['st_gst_rate'] == '5.00') {
            $lcl5CGSTTotal += $row['st_cgst'];
            $lcl5SGSTTotal += $row['st_sgst'];
            $lcl5IGSTTotal += $row['st_igst'];
        } else if($row['st_gst_rate'] == '0.00') {
            $lcl0CGSTTotal += $row['st_cgst'];
            $lcl0SGSTTotal += $row['st_sgst'];
            $lcl0IGSTTotal += $row['st_igst'];
        }       

        echo $lclDateConvert.$sep.$row['st_particulars'].$sep.$row['st_cus_name'].$sep."Sale".$sep.$row['st_sale_no'].$sep.$row['st_gstin'].$sep.$row['st_amount'].$sep."".$sep.$lclTotalAmt1.$sep.
        $lcl28IGSTBasic.$sep.$lcl28IGST.$sep.$lcl28CSGST.$sep.$lcl28CGST.$sep.$lcl28SGST.$sep.
        $lcl18IGSTBasic.$sep.$lcl18IGST.$sep.$lcl18CSGST.$sep.$lcl18CGST.$sep.$lcl18SGST.$sep.
        $lcl12IGSTBasic.$sep.$lcl12IGST.$sep.$lcl12CSGST.$sep.$lcl12CGST.$sep.$lcl12SGST.$sep.
        $lcl5IGSTBasic.$sep.$lcl5IGST.$sep.$lcl5CSGST.$sep.$lcl5CGST.$sep.$lcl5SGST.$sep.
        $lcl0IGSTBasic.$sep.$lcl0IGST.$sep.$lcl0CSGST.$sep.$lcl0CGST.$sep.$lcl0SGST.$sep."\n";
            
            }

            echo "\n\n";

            echo  $sep."Grand Total".$sep.$sep.$sep.$sep.$sep. $lclBasicAmt.$sep.$sep.$lclTotalAmt.$sep.
            $lcl28GSTTotal.$sep.$lcl28IGSTTotal.$sep.$lcl28GSTBasic.$sep.$lcl28CGSTTotal.$sep.$lcl28SGSTTotal.$sep.
            $lcl18GSTTotal.$sep.$lcl18IGSTTotal.$sep.$lcl18GSTBasic.$sep.$lcl18CGSTTotal.$sep.$lcl18SGSTTotal.$sep.
            $lcl12GSTTotal.$sep.$lcl12IGSTTotal.$sep.$lcl12GSTBasic.$sep.$lcl12CGSTTotal.$sep.$lcl12SGSTTotal.$sep.
            $lcl5GSTTotal.$sep.$lcl5IGSTTotal.$sep.$lcl5GSTBasic.$sep.$lcl5CGSTTotal.$sep.$lcl5SGSTTotal.$sep.
            $lcl0GSTTotal.$sep.$lcl0IGSTTotal.$sep.$lcl0GSTBasic.$sep.$lcl0CGSTTotal.$sep.$lcl0SGSTTotal.$sep."\n";
            
            header("Content-Type: application/xls");
            header("Content-Disposition: attachment; filename=$filename.xls");
            header("Pragma: no-cache");
            header("Expires: 0");

?>