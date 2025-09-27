<?php
	require_once './vendor/autoload.php'; 
	use chillerlan\QRCode\QRCode;
	use chillerlan\QRCode\QROptions;
	use Endroid\QrCode\Writer\PngWriter;
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Gerador de Qr Code</title>
	<link href="./css/style.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
		rel="stylesheet">
</head>

<body>
	<Header>
		<h1 id="title">QR Code Generator <span id="titlename">CodeGeni</span></h1>

	</Header>
	<div>
		<img id="imgback" src="img/pexels-natri-129208-removebg-preview.png" alt="">
		<img id="imgback2" src="img/octdes02-removebg-preview.png" alt="">
		<form action="index.php" method="POST">
			<label for="data" id="datalbl">Data</label>
			<input type="text" id="data" name="data" placeholder="Insert your data">
			<button type="submit" id="databtn">Generate QR Code</button>
			<?php
			if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['data'])) {
				try{
				$options = new QROptions([
					'version'    => 5,
					'outputType' => QRCode::OUTPUT_IMAGE_PNG,
					'eccLevel'   => QRCode::ECC_L,
				]);
				$qrcode = new QRCode($options);
				$data = $_POST['data'];
				echo 'Here is your QR Code for data: <h3>' . htmlspecialchars($data) . '</h3>';
				echo '<div id="qrcodeimg"><img src="' . $qrcode->render($data) . '" alt="QR Code"></div>';
				$qr = $qrcode->render($data);
				// Provide a download link for the QR code image
				$fileData = base64_encode($qr);
				echo "<a id='linkd' href='data:image/png;base64," . $fileData . "' download='qrcode.png'>Download</a>";
			}
				catch(Throwable $err){
				echo "there is an error". $err;
			}
			}
			?>
	</div>
	<footer>
		<p id="foottext">&copy; 2025 CodeGeni. All rights reserved.</p>
	</footer>
</body>

</html>