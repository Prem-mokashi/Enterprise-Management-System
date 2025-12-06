<?php  
     
    include_once("include/connClass.php");
    $db = new Database();
    $con = $db->getConnection();

    $lclDate1 = date("Y-m-d", strtotime($_POST["txtDate1"]));
    $lclDate2 = date("Y-m-d",strtotime("+1 day", strtotime($_POST["txtDate2"])));
        
            $lcl28SGST = 0.00; $lcl28SGSTP = 0.00;
            $lcl28CGST = 0.00; $lcl28CGSTP = 0.00;
            $lcl28IGST = 0.00; $lcl28IGSTP = 0.00;
            $lcl18SGST = 0.00; $lcl18SGSTP = 0.00;
            $lcl18CGST = 0.00; $lcl18CGSTP = 0.00;
            $lcl18IGST = 0.00; $lcl18IGSTP = 0.00;
            $lcl12SGST = 0.00; $lcl12SGSTP = 0.00;
            $lcl12CGST = 0.00; $lcl12CGSTP = 0.00;
            $lcl12IGST = 0.00; $lcl12IGSTP = 0.00;
            $lcl05SGST = 0.00; $lcl05SGSTP = 0.00;
            $lcl05CGST = 0.00; $lcl05CGSTP = 0.00;
            $lcl05IGST = 0.00; $lcl05IGSTP = 0.00;
            $lcl00SGST = 0.00; $lcl00SGSTP = 0.00;
            $lcl00CGST = 0.00; $lcl00CGSTP = 0.00;
            $lcl00IGST = 0.00; $lcl00IGSTP = 0.00;

            $filename = "GSTR 3B- Report- from ".$_POST["txtDate1"]. " to " .$_POST["txtDate2"]. " " . "Month";
            

            $lclQuery2 = "SELECT SUM(db_grand_total), SUM(db_cgst), SUM(db_sgst), SUM(db_igst) FROM debit_sale_data WHERE db_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult2 = $con->query($lclQuery2);
            // $lclTotalAmount2 = $lclResult2->fetchColumn();
            if($row2 = $lclResult2->fetchArray(SQLITE3_ASSOC)) {
                       $lclTotalAmount2 = $row2['SUM(db_grand_total)'];
                       $lclDBCGST = $row2['SUM(db_cgst)'];
                       $lclDBSGST = $row2['SUM(db_sgst)'];
                       $lclDBIGST = $row2['SUM(db_igst)'];
                      
                    }
            $lclTotalDBGSTValues = $lclDBCGST + $lclDBSGST + $lclDBIGST;


            // IGST STARTS
            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_igst) AS igst FROM sale_table WHERE st_gst_rate = '28.00' and (st_igst != '' AND st_igst != '0.00' AND st_igst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl28BasicIGST = $row['amount'];
                      $lcl28IGST = $row['igst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_igst) AS igst FROM sale_table WHERE st_gst_rate = '18.00' and (st_igst != '' AND st_igst != '0.00' AND st_igst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl18BasicIGST = $row['amount'];
                      $lcl18IGST = $row['igst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_igst) AS igst FROM sale_table WHERE st_gst_rate = '12.00' and (st_igst != '' AND st_igst != '0.00' AND st_igst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl12BasicIGST = $row['amount'];
                      $lcl12IGST = $row['igst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_igst) AS igst FROM sale_table WHERE st_gst_rate = '5.00' and (st_igst != '' AND st_igst != '0.00' AND st_igst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl05BasicIGST = $row['amount'];
                      $lcl05IGST = $row['igst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_igst) AS igst FROM sale_table WHERE st_gst_rate = '0.00' and (st_igst != '' AND st_igst != '0.00' AND st_igst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl00BasicIGST = $row['amount'];
                      $lcl00IGST = $row['igst'];
                    }

            // IGST ENDS


            //sale query starts CGST + SGST
            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_sgst) AS sgst, SUM(st_cgst) AS cgst, st_igst FROM sale_table WHERE st_gst_rate = '28.00' and (st_sgst != '' AND st_sgst != '0.00' AND st_sgst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl28BasicCSGST = $row['amount'];
                      $lcl28SGST = $row['sgst'];
                      $lcl28CGST = $row['cgst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_sgst) AS sgst, SUM(st_cgst) AS cgst FROM sale_table WHERE st_gst_rate = '18.00' and (st_sgst != '' AND st_sgst != '0.00' AND st_sgst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl18BasicCSGST = $row['amount'];
                      $lcl18SGST = $row['sgst'];
                      $lcl18CGST = $row['cgst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_sgst) AS sgst, SUM(st_cgst) AS cgst FROM sale_table WHERE st_gst_rate = '12.00' and (st_sgst != '' AND st_sgst != '0.00' AND st_sgst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl12BasicCSGST = $row['amount'];
                      $lcl12SGST = $row['sgst'];
                      $lcl12CGST = $row['cgst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_sgst) AS sgst, SUM(st_cgst) AS cgst FROM sale_table WHERE st_gst_rate = '5.00' and (st_sgst != '' AND st_sgst != '0.00' AND st_sgst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl05BasicCSGST = $row['amount'];
                      $lcl05SGST = $row['sgst'];
                      $lcl05CGST = $row['cgst'];
                    }

            $lclSql = "SELECT SUM(st_amount) AS amount, SUM(st_sgst) AS sgst, SUM(st_cgst) AS cgst FROM sale_table WHERE st_gst_rate = '0.00' and (st_sgst != '' AND st_sgst != '0.00' AND st_sgst != '0') and st_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl00BasicCSGST = $row['amount'];
                      $lcl00SGST = $row['sgst'];
                      $lcl00CGST = $row['cgst'];
                      // $lcl00IGST = $row['igst'];
                    }

            // $file_ending = "xls";
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=$filename.xls");
            header("Pragma: no-cache");
            header("Expires: 0");


            $sep = "\t";
            // echo date("F")." "."Month"." "."Tax Values"."\n\n";
            echo "GSTR 3B- Report- from ".$_POST["txtDate1"]. " to " .$_POST["txtDate2"]. " " . "Month"."\n";
            echo "Taxable Value"."\n";
            echo $sep.$sep. "Basic Amt (CGST + SGST)" .$sep.$sep. "Basic Amt (IGST)" .$sep.$sep. "SGST" .$sep.$sep. "CGST". $sep.$sep. "IGST". $sep.$sep."TOTAL"."\n";
            echo "28%".$sep.$sep.$lcl28BasicCSGST.$sep.$sep.$lcl28BasicIGST.$sep.$sep.$lcl28SGST.$sep.$sep.$lcl28CGST.$sep.$sep.$lcl28IGST."\n";
            echo "18%".$sep.$sep.$lcl18BasicCSGST.$sep.$sep.$lcl18BasicIGST.$sep.$sep.$lcl18SGST.$sep.$sep.$lcl18CGST.$sep.$sep.$lcl18IGST."\n";
            echo "12%".$sep.$sep.$lcl12BasicCSGST.$sep.$sep.$lcl12BasicIGST.$sep.$sep.$lcl12SGST.$sep.$sep.$lcl12CGST.$sep.$sep.$lcl12IGST."\n";
            echo " 5%".$sep.$sep.$lcl05BasicCSGST.$sep.$sep.$lcl05BasicIGST.$sep.$sep.$lcl05SGST.$sep.$sep.$lcl05CGST.$sep.$sep.$lcl05IGST."\n";
            echo " 0%".$sep.$sep.$lcl00BasicCSGST.$sep.$sep.$lcl00BasicIGST.$sep.$sep.$lcl00SGST.$sep.$sep.$lcl00CGST.$sep.$sep.$lcl00IGST."\n\n\n";

            //total of sales SGST and CGST
            $lclTotalSalesSGST = $lcl28SGST + $lcl18SGST + $lcl12SGST + $lcl05SGST + $lcl00SGST;
            $lclTotalSalesCGST = $lcl28CGST + $lcl18CGST + $lcl12CGST + $lcl05CGST + $lcl00CGST;
            $lclTotalSalesIGST = $lcl28IGST + $lcl18IGST + $lcl12IGST + $lcl05IGST + $lcl00IGST;
            $lclTotalBasicAmtCSGST = $lcl28BasicCSGST + $lcl18BasicCSGST + $lcl12BasicCSGST + $lcl05BasicCSGST + $lcl00BasicCSGST;
            $lclTotalBasicAmtIGST = $lcl28BasicIGST + $lcl18BasicIGST + $lcl12BasicIGST + $lcl05BasicIGST + $lcl00BasicIGST;
            $lclTotalSales = $lclTotalSalesSGST + $lclTotalSalesCGST + $lclTotalSalesIGST + $lclTotalBasicAmtCSGST + $lclTotalBasicAmtIGST;
            $lclTotalGSTValues = $lclTotalSalesSGST + $lclTotalSalesCGST + $lclTotalSalesIGST;
            $lclTotalGSTValuesFinal = $lclTotalGSTValues - $lclTotalDBGSTValues;
            
            echo "TOTAL SALE" .$sep.$sep.round($lclTotalBasicAmtCSGST).$sep.$sep.round($lclTotalBasicAmtIGST).$sep.$sep.round($lclTotalSalesSGST).$sep.$sep.round($lclTotalSalesCGST).$sep.$sep.round($lclTotalSalesIGST).$sep.$sep.round($lclTotalSales).$sep.$sep.round($lclTotalGSTValuesFinal).$sep."Total Sale Tax Value"."\n";
            echo "DEBIT NOTE".$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$lclTotalAmount2."\n";
            $lclGrandTotalSale = $lclTotalSales - $lclTotalAmount2;
            echo "GRAND TOTAL SALE".$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.round($lclGrandTotalSale)."\n\n";

            $lclQuery1 = "SELECT SUM(ci_graTotal), SUM(ci_cgst), SUM(ci_sgst), SUM(ci_igst) FROM credit_invoice WHERE ci_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult1 = $con->query($lclQuery1);
            if($row1 = $lclResult1->fetchArray(SQLITE3_ASSOC)) {
                      $lclTotalAmount1 = $row1['SUM(ci_graTotal)'];
                      $lclCRCGST = $row1['SUM(ci_cgst)'];
                      $lclCRSGST = $row1['SUM(ci_sgst)'];
                      $lclCRIGST = $row1['SUM(ci_igst)'];
                      
                    }

            $lclTotalCRGSTValues = $lclCRCGST + $lclCRSGST + $lclCRIGST;

            // IGST STARTS
            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_igst) AS igst FROM purchase_master WHERE pr_gst = '28.00' and (pr_igst != '' AND pr_igst != '0.00' AND pr_igst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl28BasicIGSTP = $row['amount'];
                      $lcl28IGSTP = $row['igst'];
                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_igst) AS igst FROM purchase_master WHERE pr_gst = '18.00' and (pr_igst != '' AND pr_igst != '0.00' AND pr_igst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl18BasicIGSTP = $row['amount'];
                      $lcl18IGSTP = $row['igst'];
                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_igst) AS igst FROM purchase_master WHERE pr_gst = '12.00' and (pr_igst != '' AND pr_igst != '0.00' AND pr_igst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl12BasicIGSTP = $row['amount'];
                      $lcl12IGSTP = $row['igst'];
                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_igst) AS igst FROM purchase_master WHERE pr_gst = '5.00' and (pr_igst != '' AND pr_igst != '0.00' AND pr_igst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl05BasicIGSTP = $row['amount'];
                      $lcl05IGSTP = $row['igst'];
                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_igst) AS igst FROM purchase_master WHERE pr_gst = '0.00' and (pr_igst != '' AND pr_igst != '0.00' AND pr_igst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);

            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                      $lcl00BasicIGSTP = $row['amount'];
                      $lcl00IGSTP = $row['igst'];
                    }

            // IGST ENDS


            // Purchase query starts CGST + SGST
            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_sgst) AS sgst, SUM(pr_cgst) AS cgst FROM purchase_master WHERE pr_gst = '28.00' and (pr_sgst != '' AND pr_sgst != '0.00' AND pr_sgst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";
            $lclResult = $con->query($lclSql);


            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                    $lcl28BasicCSGSTP = $row['amount'];
                    $lcl28SGSTP = $row['sgst'];
                    $lcl28CGSTP = $row['cgst'];

                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_sgst) AS sgst, SUM(pr_cgst) AS cgst FROM purchase_master WHERE pr_gst = '18.00' and (pr_sgst != '' AND pr_sgst != '0.00' AND pr_sgst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                    $lcl18BasicCSGSTP = $row['amount'];
                    $lcl18SGSTP = $row['sgst'];
                    $lcl18CGSTP = $row['cgst'];

                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_sgst) AS sgst, SUM(pr_cgst) AS cgst FROM purchase_master WHERE pr_gst = '12.00' and (pr_sgst != '' AND pr_sgst != '0.00' AND pr_sgst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                    $lcl12BasicCSGSTP = $row['amount'];
                    $lcl12SGSTP = $row['sgst'];
                    $lcl12CGSTP = $row['cgst'];

                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_sgst) AS sgst, SUM(pr_cgst) AS cgst FROM purchase_master WHERE pr_gst = '5.00' and (pr_sgst != '' AND pr_sgst != '0.00' AND pr_sgst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                    $lcl05BasicCSGSTP = $row['amount'];
                    $lcl05SGSTP = $row['sgst'];
                    $lcl05CGSTP = $row['cgst'];

                    }

            $lclSql = "SELECT SUM(pr_basic_amt) AS amount, SUM(pr_sgst) AS sgst, SUM(pr_cgst) AS cgst FROM purchase_master WHERE pr_gst = '0.00' and (pr_sgst != '' AND pr_sgst != '0.00' AND pr_sgst != '0') and pr_date BETWEEN '$lclDate1' and '$lclDate2'";

            $lclResult = $con->query($lclSql);
            if($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {
                    $lcl00BasicCSGSTP = $row['amount'];
                    $lcl00SGSTP = $row['sgst'];
                    $lcl00CGSTP = $row['cgst'];

                    }

            echo "ITC"."\n";
            echo $sep.$sep. "Basic Amt (CGST + SGST)" .$sep.$sep."Basic Amt (IGST)".$sep.$sep. "SGST" .$sep.$sep. "CGST". $sep.$sep. "IGST". $sep.$sep."TOTAL"."\n";
            echo "28%".$sep.$sep.$lcl28BasicCSGSTP.$sep.$sep.$lcl28BasicIGSTP.$sep.$sep.$lcl28SGSTP.$sep.$sep.$lcl28CGSTP.$sep.$sep.$lcl28IGSTP."\n";
            echo "18%".$sep.$sep.$lcl18BasicCSGSTP.$sep.$sep.$lcl18BasicIGSTP.$sep.$sep.$lcl18SGSTP.$sep.$sep.$lcl18CGSTP.$sep.$sep.$lcl18IGSTP."\n";
            echo "12%".$sep.$sep.$lcl12BasicCSGSTP.$sep.$sep.$lcl12BasicIGSTP.$sep.$sep.$lcl12SGSTP.$sep.$sep.$lcl12CGSTP.$sep.$sep.$lcl12IGSTP."\n";
            echo " 5%".$sep.$sep.$lcl05BasicCSGSTP.$sep.$sep.$lcl05BasicIGSTP.$sep.$sep.$lcl05SGSTP.$sep.$sep.$lcl05CGSTP.$sep.$sep.$lcl05IGSTP."\n";
            echo " 0%".$sep.$sep.$lcl00BasicCSGSTP.$sep.$sep.$lcl00BasicIGSTP.$sep.$sep.$lcl00SGSTP.$sep.$sep.$lcl00CGSTP.$sep.$sep.$lcl00IGSTP."\n\n\n";
            
            $lclTotalPurSGST = $lcl28SGSTP+$lcl18SGSTP+$lcl12SGSTP+$lcl05SGSTP+$lcl00SGSTP;
            $lclTotalPurCGST = $lcl28CGSTP+$lcl18CGSTP+$lcl12CGSTP+$lcl05CGSTP+$lcl00CGSTP;
            $lclTotalPurIGST = $lcl28IGSTP+$lcl18IGSTP+$lcl12IGSTP+$lcl05IGSTP+$lcl00IGSTP;
            $lclTotalBasicAmtCSGSTP = $lcl28BasicCSGSTP + $lcl18BasicCSGSTP + $lcl12BasicCSGSTP + $lcl05BasicCSGSTP + $lcl00BasicCSGSTP;
            $lclTotalBasicAmtIGSTP = $lcl28BasicIGSTP + $lcl18BasicIGSTP + $lcl12BasicIGSTP + $lcl05BasicIGSTP + $lcl00BasicIGSTP;
            $lclTotalPur = $lclTotalPurSGST + $lclTotalPurCGST + $lclTotalPurIGST + $lclTotalBasicAmtCSGSTP + $lclTotalBasicAmtIGSTP;
            $lclTotalPurGSTValues = $lclTotalPurSGST + $lclTotalPurCGST + $lclTotalPurIGST;
            $lclTotalGSTValuesFinalPur = $lclTotalPurGSTValues - $lclTotalCRGSTValues;
            
            echo "TOTAL PURCHASE" .$sep.$sep.round($lclTotalBasicAmtCSGSTP).$sep.$sep.round($lclTotalBasicAmtIGSTP).$sep.$sep.round($lclTotalPurSGST).$sep.$sep.round($lclTotalPurCGST).$sep.$sep.round($lclTotalPurIGST).$sep.$sep.round($lclTotalPur).$sep.$sep.round($lclTotalGSTValuesFinalPur).$sep."Total Purchase Tax Value"."\n";

            echo "CREDIT NOTE".$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.round($lclTotalAmount1)."\n";
            $lclGrandTotalPurchase = $lclTotalPur - $lclTotalAmount1;

            echo "GRAND TOTAL PURCHASE".$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.round($lclGrandTotalPurchase)."\n\n";
            // echo "GST Pay/ Refund";
            $lclTotal = $lclGrandTotalSale - $lclGrandTotalPurchase;
            $lclPayRefund = $lclTotalGSTValuesFinal - $lclTotalGSTValuesFinalPur;
            echo $sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.$sep.round($lclTotal).$sep.$sep.round($lclPayRefund).$sep."GST Pay/Refund"."\n\n\n\n\n";

            // purchase details

            $lclQuery = "SELECT * FROM invoice WHERE in_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY in_id ASC";
            $lclResult = $con->query($lclQuery);
            $sep = "\t";
            $lclBasicAmt = 0;
            $lclCGST = 0;
            $lclSGST = 0;
            $lclIGST = 0;
            $lclTotalAmt = 0;

            echo "Purchase Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep."CGST".$sep."SGST".$sep."IGST".$sep."Total"."\n";

            while($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {

                    $lclDateConvert = date("d/m/Y", strtotime($row["in_date"]));
                    $lclBasicAmt += $row['in_total'];
                    $lclCGST += $row['in_cgst'];
                    $lclSGST += $row['in_sgst'];
                    $lclIGST += $row['in_igst'];
                    $lclTotalAmt += $row['in_graTotal'];
                    
                    echo $lclDateConvert.$sep.$row['in_invoice_no'].$sep.$row['in_supplier'].$sep.$row['in_gstin'].$sep.$row['in_total'].$sep.$row['in_cgst'].$sep.$row['in_sgst'].$sep.$row['in_igst'].$sep.$row['in_graTotal']."\n";
                    }

            echo "\n\n";
            echo  "Purchase Total".$sep.$sep.$sep.$sep.round($lclBasicAmt).$sep.round($lclCGST).$sep.round($lclSGST).$sep.round($lclIGST).$sep.round($lclTotalAmt).$sep."\n\n\n\n";



            // Sale Details

            $lclQuery = "SELECT * FROM sale_data WHERE sd_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY sd_id ASC";
            $lclResult = $con->query($lclQuery);
             $sep = "\t";
             $lclBasicAmt = 0;
             $lclCGST = 0;
             $lclSGST = 0;
             $lclIGST = 0;
             $lclTotalAmt = 0;

            echo "Sale Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep. "CGST".$sep."SGST".$sep."IGST".$sep."Total"."\n";

            while($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {

                    $lclTotalWithGST = $row['sd_sub_total'] + $row['sd_cgst'] + $row['sd_sgst'] + $row['sd_igst'];
                    $lclDateConvert = date("d/m/Y", strtotime($row["sd_date"]));
                    $lclBasicAmt += $row['sd_sub_total'];
                    $lclCGST += $row['sd_cgst'];
                    $lclSGST += $row['sd_sgst'];
                    $lclIGST += $row['sd_igst'];
                    $lclTotalAmt += round($row['sd_sub_total']) + round($row['sd_cgst']) + round($row['sd_sgst']) + round($row['sd_igst']);

                    echo $lclDateConvert.$sep.$row['sd_sale_no'].$sep.$row['sd_cus_name'].$sep.$row['sd_gstin'].$sep.$row['sd_sub_total'].$sep.$row['sd_cgst'].$sep.$row['sd_sgst'].$sep.$row['sd_igst'].$sep.$lclTotalWithGST."\n";

                    
                }

            echo "\n\n";
            echo  "Sale Total".$sep.$sep.$sep.$sep.round($lclBasicAmt).$sep.round($lclCGST).$sep.round($lclSGST).$sep.round($lclIGST).$sep.round($lclTotalAmt).$sep."\n\n\n";



            // credit Details


            $lclQuery = "SELECT * FROM credit_invoice WHERE ci_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY ci_id ASC";
            $lclResult = $con->query($lclQuery);
            $sep = "\t";
            $lclBasicAmt = 0;
            $lclCGST = 0;
            $lclSGST = 0;
            $lclIGST = 0;
            $lclTotalAmt = 0;

            echo "Credit Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep."CGST".$sep."SGST".$sep."IGST".$sep."Total"."\n";

            while($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {

                    $lclDateConvert = date("d/m/Y", strtotime($row["ci_date"]));
                    $lclBasicAmt += $row['ci_total'];
                    $lclCGST += $row['ci_cgst'];
                    $lclSGST += $row['ci_sgst'];
                    $lclTotalAmt += $row['ci_graTotal'];
                    
                    echo $lclDateConvert.$sep.$row['ci_invoice_no'].$sep.$row['ci_supplier'].$sep.$row['ci_gstin'].$sep.$row['ci_total'].$sep.$row['ci_cgst'].$sep.$row['ci_sgst'].$sep.$row['ci_igst'].$sep.$row['ci_graTotal']."\n";
                    }

            echo "\n\n";
            echo  "Credit Total".$sep.$sep.$sep.$sep.round($lclBasicAmt).$sep.round($lclCGST).$sep.round($lclSGST).$sep.round($lclIGST).$sep.round($lclTotalAmt).$sep."\n\n\n\n";
            

            // debit Details

        
            $lclQuery = "SELECT * FROM debit_sale_data WHERE db_date BETWEEN '$lclDate1' and '$lclDate2' ORDER BY db_id ASC";
            $lclResult = $con->query($lclQuery);
             $sep = "\t";
             $lclBasicAmt = 0;
             $lclCGST = 0;
             $lclSGST = 0;
             $lclIGST = 0;
             $lclTotalAmt = 0;

            echo "Debit Summary"."\n\n";
            // echo "Taxable Value"."\n";
            echo "Date" .$sep. "Bill no" .$sep. "Client Name  " .$sep. "GSTIN". $sep. "Basic Amt". $sep. "CGST".$sep."SGST".$sep."IGST".$sep."Total"."\n";

            while($row = $lclResult->fetchArray(SQLITE3_ASSOC)) {

                    $lclTotalWithGST = $row['db_sub_total'] + $row['db_cgst'] + $row['db_sgst'] + $row['db_igst'];
                    $lclDateConvert = date("d/m/Y", strtotime($row["db_date"]));
                    $lclBasicAmt += $row['db_sub_total'];
                    $lclCGST += $row['db_cgst'];
                    $lclSGST += $row['db_sgst'];
                    $lclIGST += $row['db_igst'];
                    $lclTotalAmt += $row['db_sub_total'] + $row['db_cgst'] + $row['db_sgst'] + $row['db_igst'];

                    echo $lclDateConvert.$sep.$row['db_sale_no'].$sep.$row['db_cus_name'].$sep.$row['db_gstin'].$sep.$row['db_sub_total'].$sep.$row['db_cgst'].$sep.$row['db_sgst'].$sep.$row['db_igst'].$sep.$lclTotalWithGST."\n";
                    
                }

                echo "\n\n";
                echo  "Debit Total".$sep.$sep.$sep.$sep.round($lclBasicAmt).$sep.round($lclCGST).$sep.round($lclSGST).$sep.round($lclIGST).$sep.round($lclTotalAmt).$sep."\n";

?>