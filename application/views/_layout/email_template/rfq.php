<?php 
$body_att = 'colspan="2" align="left" style="background-color:#000;color:#E84704;text-align: center;"';
$body_att1 = 'colspan="2" align="left" style="background-color:#57585B;color:#fff;"';

// Get data
$ip =$_SERVER['REMOTE_ADDR'];
$data['IP Address'] = $_SERVER["REMOTE_ADDR"];

// Set template

$subject = "Rfq - ";
?>
<html>
<head>
<title>RFQ - Form</title>
</head>
<body>

<div style='margin-top:-10px'>
		<table width='70%' border='1' cellpadding='6' cellspacing='5' style='font-family:Verdana;font-size:12px; border-collapse:collapse'>
			<tr>
				<td style='border:0; text-align:center' colspan='2'>
					<img src='https://crisptechllc.com/assets/uploads/logo/logo165585253748.png' width='190' />
				</td>
			</tr>
			<?foreach($data as $key => $val):?>
				<tr>
					<td style="text-transform:capitalize;"><?=str_replace(array('_','rfq'),array(' ',''),$key)?></td>
					<td><?=$val?></td>
				</tr>
			<?endforeach;?>
				
		</table>
	</div>
</body></html>