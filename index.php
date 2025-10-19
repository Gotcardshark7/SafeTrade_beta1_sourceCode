<?php
	include 'includes/function.php';
	include 'includes/phpForm.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/styles.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<title></title>
</head>
<body>
<div class="imgCarousel">
	<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  		<div class="carousel-inner">
   		 <div class="carousel-item active bgc1">
    	</div>
   		 <div class="carousel-item bgc2">
   		 </div>
    	<div class="carousel-item bgc3">
    	</div>
 	 </div>
	</div>
</div>
<?php
include 'includes/nav.php';
?>
<?php
include 'includes/conf.php';
$show = TRUE;
if ($show) {
        echo "<div class='container'>";
if ($show) {
    $sqlCheckShoes = "SELECT * FROM articles";
    $sqlComments = "SELECT comentary_Id, comment, user_id FROM comments";
    $resultSqlCheckShoes = $conn->query($sqlCheckShoes);
    $resultSqlComment = $conn->query($sqlComments);
    $shoesArray = array();
    if ($resultSqlCheckShoes->num_rows > 0) {
        $counter = 0;
        $atribute = 0;
        $allId = array();
        $commentsArray = array();
        if ($resultSqlComment->num_rows > 0) {
            $commentResult = array("id" => "");
            while ($row2 = $resultSqlComment->fetch_assoc()) {
                $commentResult = ["id" => $row2['comentary_Id']];
            }
        }
        echo "<div class='row d-flex mt-5 mb-3'>"; 
        while ($row = $resultSqlCheckShoes->fetch_assoc()) {
            $shoesArray[] = $row;
			$allId = $row['id'];
			// fetch comments for this product to expose them to the modal as JSON
			$commentsForThis = array();
			$sqlCommentsForThis = "SELECT c.*, u.user_name FROM comments c LEFT JOIN user u ON c.user_id = u.id WHERE c.product_id = '" . $conn->real_escape_string($allId) . "' ORDER BY c.comentary_Id DESC";
			$resCommentsForThis = $conn->query($sqlCommentsForThis);
			if ($resCommentsForThis && $resCommentsForThis->num_rows > 0) {
				while ($rC = $resCommentsForThis->fetch_assoc()) {
					$commentsForThis[] = $rC;
				}
			}
			$commentsJson = htmlspecialchars(json_encode($commentsForThis), ENT_QUOTES);
            
            // Card
            echo "<div class='col-3 d-flex mb-2' data-aos='fade-right'>";
            echo "<div class='card cardArticle d-flex flex-column justify-content-center' id='selectShoesFromIndex' data-shoes='shoes' data-cardShoes='$atribute'>";
            echo "<div class='imgFix d-flex justify-content-center align-items-center'>";
            echo "<img width='50%' height='50px' class='img-fluid m-5' src='img/".$row['image']."'>";
            echo "</div>";
            echo "<div class='card-body'>";
            echo "<h5 class='card-title text-center p-0'>".$row['model']."</h5>";
            echo "<p class='card-text text-center p-0'>".$row['description_card']."</p>";
            echo "</div>";
            echo "<div class='d-flex justify-content-center align-items-center'>";
            echo "<h7 class='text-center' style='color:#248Eff;'>article by ".$row['user_name']. "</h7>";
            echo "</div>";
            echo "<div class='d-flex justify-content-center align-items-center'>";
            echo "<h7 class='text-center'>US$ ".$row['price']. "</h7>";
            echo "</div>";
            echo "<div class='d-flex justify-content-center align-items-center mt-2 mb-2'>";
            // Button to open modal
            echo "<button class='cardButton' id='sendDataShoes' type='button' onclick='openArticle($atribute)'>view</button>";
            echo "</div>";
            echo "</div>"; 
            echo "</div>";

            // Modal for this card
			$logged = (function_exists('isLoggedIn') && isLoggedIn()) ? '1' : '0';
			echo "<div class='modalArticle justify-content-center align-items-center' id='modalArticle_$atribute' data-comments='$commentsJson' data-logged='$logged' data-productid='$allId' style='display:none;'>";
            echo "<div class='ShowArticle'>";
            echo "<div class='d-flex justify-content-end'>";            
            echo "<button class='btnModalMenu1 m-3 closemodal' onclick='closeArticle($atribute)'>";
            echo "<svg fill='#000' class='p-2' height='30px' width='30px' version='1.1' id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink'
            viewBox='0 0 460.775 460.775' xml:space='preserve'>
            <path d='M285.08,230.397L456.218,59.27c6.076-6.077,6.076-15.911,0-21.986L423.511,4.565c-2.913-2.911-6.866-4.55-10.992-4.55
            c-4.127,0-8.08,1.639-10.993,4.55l-171.138,171.14L59.25,4.565c-2.913-2.911-6.866-4.55-10.993-4.55
            c-4.126,0-8.08,1.639-10.992,4.55L4.558,37.284c-6.077,6.075-6.077,15.909,0,21.986l171.138,171.128L4.575,401.505
            c-6.074,6.077-6.074,15.911,0,21.986l32.709,32.719c2.911,2.911,6.865,4.55,10.992,4.55c4.127,0,8.08-1.639,10.994-4.55
            l171.117-171.12l171.118,171.12c2.913,2.911,6.866,4.55,10.993,4.55c4.128,0,8.081-1.639,10.992-4.55l32.709-32.719
            c6.074-6.075,6.074-15.909,0-21.986L285.08,230.397z'/>";
            echo "</svg>";
            echo "</button>";
            echo "</div>";
            echo "<h4 class='text-center publishedBy mb-5'>Article published by ".$row['user_name']."</h4>";
            echo "<div class='d-flex justify-content-center'>";
            echo    "<div class='aticlesDiv myStyleBackground2 d-flex justify-content-center align-items-center mb-5'>";
            echo        "<div class='imageOfArticle d-flex justify-content-center'>";
            echo            "<img style= 'border-radius: 15px; max-width: 546px;' src='img/" .$row['image']."'>";
            echo        "</div>";
            echo    "</div>";
            echo    "<div class='aticlesDiv d-flex flex-column justify-content-center align-items-center'>";
            echo        "<div class='mt-5'>";
            echo             "<h7 class='letterColor'>".$row['user_name']."</h7>";
            echo        "</div>";                   
            echo        "<div class='mt-5'>";
            echo             "<h7 class='letterColor'>test_user_img</h7>";
            echo        "</div>";               
            echo        "<div class='mt-5'>";
            echo             "<h7 class='letterColor'>" .$row['description_card']. "</h7>";
            echo        "</div>";                
            echo        "<div class='mt-5' mb-5>";
            echo             "<h7 class='letterColor'>sistema de ratificacion</h7>";
            echo        "</div>";
            echo        "<div class='d-flex justify-content-center mt-5'>";
            echo            "<button class ='forAllButtons'>Buy</button>";
            echo        "</div>";
            echo    "</div>";
            echo "</div>";
            echo "<h5 class='text-center colorDescription mt-2'>description</h5>";      
            echo "<div class='d-flex justify-content-center'>";
            echo    "<div class='aticlesComents descriptionArticles d-flex justify-content-center align-items-center'>";
            echo        "<p class='descriptionArcicle text-center myStyleBackground2'>" .$row['description']. "</p>";
            echo    "</div>";             
            echo "</div>";
            echo "<h6 class='text-center colorDescription'>leave your comment at here</h6>";
            echo "<div class='d-flex justify-content-center align-items-center m-2'>";
            echo "<div class='container containerChat d-flex justify-content-evenly align-items-center'>";
			echo    "<div class='aticlesComents d-flex justify-content-evenly align-items-center'>";
			if ($logged === '1') {
				echo "<textarea class='comentary commentBox' data-commentid='$allId'></textarea>";
			} else {
				echo "<div class='not-logged-message'>Please <a href='login.php'>log in</a> to comment.</div>";
			}
			echo    "</div>";           
			echo    "<div class='aticlesComents containerSendMessage d-flex justify-content-start align-items-center'>";
			if ($logged === '1') {
				echo "<button class='sendMessageArticle forAllButtons' onclick='sendAllMessage($allId)'>Send</button>";
			} else {
				echo "<button class='sendMessageArticle forAllButtons disabled' disabled>Send</button>";
			}
			echo    "</div>";             
            echo "</div>";
            echo "</div>";
            echo "<div class='d-flex justify-content-center align-items-center'>";
			echo "    <div class=' myStyleBackgroundForBoxComments d-flex flex-column align-items-start p-3' style='max-width:600px;'>";
			// Render comments specific for this modal (if any)
			if (!empty(
				$commentsForThis
			)) {
				echo "<div class='commentsList w-100'>";
				// iterate comments and show author and text (escape output)
				foreach ($commentsForThis as $c) {
					$author = htmlspecialchars($c['user_name'] ?? 'Anonymous', ENT_QUOTES);
					$text = nl2br(htmlspecialchars($c['comment'] ?? '', ENT_QUOTES));
					echo "<div class='singleComment mb-2' style='width:100%;'>";
					echo "<strong class='commentAuthor'>" . $author . ":</strong> ";
					echo "<span class='commentText'>" . $text . "</span>";
					echo "</div>";
				}
				echo "</div>";
			} else {
				echo "<div class='noComments w-100'><em>No comments yet</em></div>";
			}
			echo "    </div>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            $atribute++;
            $counter++;

            if ($counter % 4 == 0 && $counter < $resultSqlCheckShoes->num_rows) {
                echo "</div><div class='row d-flex mt-3 mb-3'>";
            }
        }
        echo "</div>";
    }
    
}
echo "</div>"; 
}
?>

<div class="container-fluid lastDiv d-flex justify-content-center align-items-center mt-5 mb-5" data-aos='fade-right'>
		<div class="d-flex justify-content-evenly hijoFld">
			<div class="money">
				<svg version="1.1" class="img-fluid" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
					 viewBox="0 0 512 512" xml:space="preserve">
				<path style="fill:#fff;" d="M500.156,99.907v232.344H11.839V99.907c0-15.835,12.839-28.674,28.674-28.674h430.968
					C487.317,71.232,500.156,84.071,500.156,99.907z"/>
				<path style="fill:#fff;" d="M500.156,332.251v21.781c0,15.824-12.839,28.663-28.674,28.663H301.733h-83.548H40.514
					c-15.835,0-28.674-12.839-28.674-28.663v-21.781L500.156,332.251L500.156,332.251z"/>
				<path style="fill:#fff;" d="M500.156,99.907v232.344H204.293L347.12,71.232h124.362
					C487.317,71.232,500.156,84.071,500.156,99.907z"/>
				<polygon style="fill:#fff;" points="319.76,440.765 200.171,440.765 208.817,412.896 218.186,382.694 301.733,382.694 
					311.114,412.896 "/>
				<polygon style="fill:#fff;" points="311.114,412.896 208.817,412.896 218.186,382.694 301.733,382.694 "/>

				<g>
					<path style="fill:#000;" d="M471.485,59.389H40.515C18.175,59.389,0,77.564,0,99.904v254.123
						c0,22.34,18.175,40.515,40.515,40.515h161.6l-10.669,34.381h-10.932c-6.541,0-11.844,5.303-11.844,11.844
						c0,6.541,5.303,11.844,11.844,11.844h158.899c6.54,0,11.844-5.303,11.844-11.844c0-6.541-5.304-11.844-11.844-11.844h-10.931
						l-10.669-34.381h153.672c22.34,0,40.515-18.175,40.515-40.515V99.904C512,77.564,493.825,59.389,471.485,59.389z M40.515,83.077
						h430.97c9.279,0,16.827,7.548,16.827,16.827v220.502H23.688V99.904C23.688,90.626,31.236,83.077,40.515,83.077z M303.679,428.923
						h-87.431l10.669-34.381h66.094L303.679,428.923z M471.485,370.854H40.515c-9.279,0-16.827-7.548-16.827-16.827v-9.932h464.624
						v9.932C488.312,363.304,480.764,370.854,471.485,370.854z"/>
					<path style="fill:#248EFF;" d="M152.027,130.991h24.975l2.383,14.375l11.158,82.064c0.798,5.871,5.812,10.249,11.736,10.249h5.063
						c-10.116,5.581-16.986,16.352-16.986,28.699c0,18.062,14.695,32.758,32.758,32.758s32.758-14.695,32.758-32.758
						c0-12.349-6.87-23.118-16.986-28.699h45.167c-10.116,5.581-16.986,16.352-16.986,28.699c0,18.062,14.695,32.758,32.757,32.758
						s32.757-14.695,32.757-32.758c0-12.349-6.87-23.118-16.986-28.699h10.689c5.924,0,10.938-4.378,11.736-10.249l11.181-82.234
						c0.461-3.389-0.566-6.81-2.815-9.386c-2.248-2.575-5.503-4.053-8.921-4.053H201.141l-2.41-14.546
						c-0.948-5.716-5.891-9.908-11.684-9.908h-35.018c-6.541,0-11.844,5.303-11.844,11.844S145.486,130.991,152.027,130.991z
						 M223.116,275.448c-5.002,0-9.07-4.068-9.07-9.07c0-5.001,4.068-9.069,9.07-9.069c5.002,0,9.07,4.068,9.07,9.069
						C232.186,271.379,228.118,275.448,223.116,275.448z M299.826,275.448c-5.002,0-9.069-4.068-9.069-9.07
						c0-5.001,4.068-9.069,9.069-9.069c5.001,0,9.069,4.068,9.069,9.069C308.895,271.379,304.828,275.448,299.826,275.448z
						 M323.904,155.444l-7.96,58.546h-103.32l-7.96-58.546H323.904z"/>
				</g>
			</svg>
			</div>
			<div class="truck">
			<svg version="1.1" class="img-fluid" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 511.999 511.999" xml:space="preserve">
					<g>
						<polygon style="fill:#fff;" points="344.817,197.214 28.705,197.214 12.245,197.214 12.245,125.62 361.276,125.62 
							361.276,197.214 	"/>
						<rect x="28.705" y="197.208" style="fill:#fff;" width="316.112" height="175.544"/>
					</g>
				
						<path style="fill:#248EFF;" d="M499.75,372.759v42.704h-39.692h-0.012c-5.462-24.444-27.261-42.704-53.322-42.704h78.514H499.75z"
							/>
						<path style="fill:#fff;" d="M406.724,372.759c-26.049,0-47.848,18.26-53.31,42.704h-0.012H183.356
							c-5.438-24.444-27.261-42.704-53.334-42.704h24.971H303.46h41.357H406.724z"/>
						<path style="fill:#248EFF;" d="M20.99,372.759h109.032c-26.061,0-47.885,18.26-53.322,42.704H20.99
							C20.99,415.463,20.99,372.759,20.99,372.759z"/>
						<polygon style="fill:#248EFF;" points="451.963,219.601 485.237,305.365 390.509,305.365 390.509,219.601 	"/>
					</g>
					<g>
						<path style="fill:#248EFF;" d="M406.724,372.759c26.061,0,47.86,18.26,53.322,42.704c0.87,3.858,1.323,7.875,1.323,12.002
							c0,30.213-24.469,54.694-54.645,54.694c-30.164,0-54.632-24.481-54.632-54.694c0-4.127,0.453-8.144,1.323-12.002
							C358.876,391.018,380.675,372.759,406.724,372.759z"/>
						<path style="fill:#248EFF;" d="M183.356,415.463c0.857,3.833,1.31,7.826,1.31,11.928c0,30.176-24.469,54.632-54.645,54.632
							c-30.164,0-54.633-24.457-54.633-54.632c0-4.103,0.453-8.095,1.31-11.928c5.438-24.444,27.261-42.704,53.322-42.704
							C156.095,372.759,177.919,391.018,183.356,415.463z"/>
						<polygon style="fill:#666666;" points="485.237,305.365 485.237,372.759 406.724,372.759 344.817,372.759 344.817,219.601 
							390.509,219.601 390.509,305.365 	"/>
					</g>
						<path style="fill:#000;" d="M499.753,360.507h-2.264v-55.138c0-1.515-0.28-3.018-0.83-4.431l-33.284-85.768
							c-1.827-4.711-6.362-7.816-11.416-7.816h-83.821c3.249-2.202,5.384-5.924,5.384-10.144v-71.587c0-6.764-5.484-12.247-12.247-12.247
							h-87.858c4.769-4.136,9.02-8.749,12.712-13.861c23.023-31.874,15.525-70.488,15.193-72.116c-0.665-3.276-2.639-6.138-5.467-7.922
							c-2.828-1.783-6.259-2.333-9.506-1.523c-31.75,7.937-57.035,28.93-73.125,60.709c-1.271,2.511-2.431,4.992-3.499,7.426
							c-6.017-4.817-13.639-7.706-21.926-7.706h-2.075c-8.289,0-15.911,2.89-21.928,7.707c-1.069-2.436-2.229-4.917-3.499-7.428
							c-16.088-31.779-41.374-52.772-73.125-60.709c-3.244-0.811-6.677-0.261-9.506,1.523c-2.828,1.784-4.802,4.645-5.467,7.922
							c-0.332,1.628-7.829,40.243,15.193,72.116c3.692,5.113,7.943,9.725,12.712,13.861H12.247C5.484,113.376,0,118.859,0,125.623v71.587
							c0,6.764,5.484,12.247,12.247,12.247h4.217V361.38c-4.523,1.8-7.724,6.209-7.724,11.373v42.705c0,6.764,5.484,12.247,12.247,12.247
							h42.167c0.17,36.734,30.101,66.567,66.873,66.567s66.702-29.833,66.873-66.567h142.954c0.134,36.804,30.079,66.705,66.874,66.705
							s66.742-29.902,66.874-66.705h26.15c6.763,0,12.247-5.483,12.247-12.247v-42.705C512,365.991,506.517,360.507,499.753,360.507z
							 M181.719,385.004h173.339c-4.454,5.423-8.061,11.563-10.65,18.208H192.366C189.778,396.567,186.173,390.427,181.719,385.004z
							 M175.06,137.871h23.4v47.093h-23.4V137.871z M198.461,209.457v151.051h-23.4V209.457L198.461,209.457L198.461,209.457z
							 M332.565,219.6v140.907h-109.61V209.456h109.61V219.6z M357.059,360.507v-128.66h21.209v73.522
							c0,6.764,5.484,12.247,12.247,12.247h82.483v42.892H357.059z M467.353,293.122h-64.593v-61.275h40.815L467.353,293.122z
							 M349.028,184.964H222.955v-47.093h126.074V184.964z M235.416,89.066c10.405-20.244,24.786-34.501,42.862-42.545
							c-0.235,10.672-2.585,25.614-12.004,38.653c-8.59,11.893-21.804,20.254-39.404,24.965
							C228.784,103.956,231.532,96.621,235.416,89.066z M185.724,102.878h2.075c5.825,0,10.565,4.695,10.653,10.499h-23.384
							C175.158,107.573,179.9,102.878,185.724,102.878z M95.307,46.551c18.048,8.049,32.406,22.296,42.799,42.516
							c3.883,7.555,6.632,14.89,8.546,21.073c-17.514-4.687-30.682-12.988-39.274-24.786C97.947,72.402,95.571,57.322,95.307,46.551z
							 M24.493,137.871h126.074v47.093H24.493V137.871z M150.567,209.457v151.051H40.957V209.457L150.567,209.457L150.567,209.457z
							 M33.234,385.004h45.101c-4.455,5.423-8.061,11.563-10.647,18.208H33.234V385.004z M130.027,469.779
							c-23.373,0-42.387-19.015-42.387-42.388s19.014-42.387,42.387-42.387s42.387,19.014,42.387,42.387S153.4,469.779,130.027,469.779z
							 M406.729,469.918c-23.373,0-42.387-19.046-42.387-42.457c0-23.411,19.014-42.457,42.387-42.457
							c23.373,0,42.387,19.046,42.387,42.457C449.116,450.872,430.101,469.918,406.729,469.918z M487.507,403.212h-18.456
							c-2.59-6.646-6.196-12.786-10.65-18.208h26.842c0.02,0,0.039-0.002,0.059-0.002h2.204L487.507,403.212L487.507,403.212z"/>
						<circle style="fill:#000;" cx="130.023" cy="427.397" r="12.247"/>
						<circle style="fill:#000;" cx="406.725" cy="427.397" r="12.247"/>
					</g>
				</svg>
			</div>
			<div class="box">
			<svg version="1.1" class=" img-fluid" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 511.997 511.997" xml:space="preserve">
					<g>
						<polygon style="fill:#248EFF;" points="499.206,134.169 499.206,233.928 476.264,233.928 35.731,233.928 12.789,233.928 
							12.789,134.169 	"/>
						<rect x="35.731" y="233.929" style="fill:#fff;" width="440.533" height="244.647"/>
					</g>
					<path style="fill:#000;" d="M499.212,121.376H364.314c10.881-7.56,20.085-16.659,27.548-27.291
						c16.78-23.905,7.609-50.047-10.122-63.517c-17.709-13.45-45.31-15.27-63.815,7.276c-13.081,15.939-22.13,33.134-28.347,48.454
						c-8.145-8.431-19.553-13.691-32.173-13.691h-2.807c-12.62,0-24.03,5.258-32.173,13.691c-6.218-15.319-15.266-32.515-28.347-48.454
						c-18.507-22.545-46.108-20.727-63.815-7.276c-17.731,13.47-26.902,39.612-10.122,63.515c7.463,10.632,16.667,19.731,27.548,27.291
						H12.788C5.726,121.375,0,127.1,0,134.163v99.767c0,7.063,5.726,12.788,12.788,12.788h10.157V478.58
						c0,7.063,5.726,12.788,12.788,12.788h186.892h66.747h186.892c7.062,0,12.788-5.725,12.788-12.788V246.717h10.156
						c7.062,0,12.788-5.725,12.788-12.788v-99.767C512,127.101,506.274,121.376,499.212,121.376z M486.424,221.141H302.162v-74.191
						h184.262V221.141z M235.415,146.952h41.171v74.191h-41.171V146.952z M337.696,54.07c4.716-5.746,10.117-7.909,15.259-7.909
						c4.963,0,9.684,2.017,13.314,4.774c7.412,5.631,13.081,16.461,4.661,28.456c-13.704,19.521-35.59,32.63-65.208,39.094
						C310.135,101.987,319.381,76.386,337.696,54.07z M254.597,98.184h2.807c10.577,0,19.182,8.605,19.182,19.182v4.009h-41.171v-4.009
						C235.415,106.789,244.019,98.184,254.597,98.184z M145.733,50.935c3.629-2.757,8.349-4.774,13.314-4.774
						c5.142,0,10.544,2.164,15.259,7.909c18.215,22.194,27.488,47.859,31.937,64.405c-29.598-6.468-51.472-19.573-65.169-39.086
						C132.652,67.395,138.321,56.565,145.733,50.935z M25.576,146.952h184.263v74.191H25.576V146.952z M48.521,246.717h161.317v219.075
						H48.521V246.717z M235.415,465.792V246.717h41.171v219.075L235.415,465.792L235.415,465.792z M463.48,465.792H302.162V246.717
						h161.316v219.075H463.48z"/>
				</svg>
			</div>
		</div>
</div>

<?php if(isLoggedIn()): ?>

	<h2 id="StUSer" class="text-center"><?php $_SESSION['user_name']?></h2>


<?php endif; ?>

<footer class="d-flex align-items-center mt-5 bg-dark ">
	
</footer>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="js/main.js"></script>
<!-- Inline login modal (used when trying to comment while not logged) -->
<div id="inlineLoginModal" class="inline-login-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
	<div style="background:#fff; padding:20px; border-radius:8px; width:320px;">
		<h5>Log in</h5>
		<div id="inlineLoginError" style="color:red; display:none;"></div>
		<div style="margin-top:10px;"><input id="inlineEmail" placeholder="Email" class="form-control" /></div>
		<div style="margin-top:10px;"><input id="inlinePassword" type="password" placeholder="Password" class="form-control" /></div>
		<div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center;">
			<button id="inlineLoginSubmit" class="btn btn-primary">Login</button>
			<button id="inlineLoginCancel" class="btn btn-secondary">Cancel</button>
		</div>
	</div>
</div>
</body>
</html>