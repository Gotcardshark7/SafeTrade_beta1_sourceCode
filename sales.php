<?php 
include 'includes/function.php';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/styles.css">
	<link rel="stylesheet" type="text/css" href="css/salesStyles.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.7.1.js"integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="crossorigin="anonymous">
    	    
    </script>
	<title></title>
</head>
<body>
<?php
	include 'includes/navSales.php';
?>
<div class="modalCss">
	<div class="contentModal bg-dark">
		<div class="d-flex justify-content-end m-2">
			<button class="btnModal" onclick="shoppingCarHidden()">
				<svg fill="#248EFF" class="p-2" height="40px" width="40px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
			 viewBox="0 0 460.775 460.775" xml:space="preserve">
					<path d="M285.08,230.397L456.218,59.27c6.076-6.077,6.076-15.911,0-21.986L423.511,4.565c-2.913-2.911-6.866-4.55-10.992-4.55
						c-4.127,0-8.08,1.639-10.993,4.55l-171.138,171.14L59.25,4.565c-2.913-2.911-6.866-4.55-10.993-4.55
						c-4.126,0-8.08,1.639-10.992,4.55L4.558,37.284c-6.077,6.075-6.077,15.909,0,21.986l171.138,171.128L4.575,401.505
						c-6.074,6.077-6.074,15.911,0,21.986l32.709,32.719c2.911,2.911,6.865,4.55,10.992,4.55c4.127,0,8.08-1.639,10.994-4.55
						l171.117-171.12l171.118,171.12c2.913,2.911,6.866,4.55,10.993,4.55c4.128,0,8.081-1.639,10.992-4.55l32.709-32.719
						c6.074-6.075,6.074-15.909,0-21.986L285.08,230.397z"/>
				</svg>
			</button>
		</div>
	</div>
</div>
<div class="modalCssChat">
	<div class="contentModalChat bg-dark">
		<div class="d-flex justify-content-end m-2">
			<button class="btnModalChat" onclick="hiddenChat()">
				<svg fill="#248EFF" class="p-2" height="40px" width="40px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
			 viewBox="0 0 460.775 460.775" xml:space="preserve">
					<path d="M285.08,230.397L456.218,59.27c6.076-6.077,6.076-15.911,0-21.986L423.511,4.565c-2.913-2.911-6.866-4.55-10.992-4.55
						c-4.127,0-8.08,1.639-10.993,4.55l-171.138,171.14L59.25,4.565c-2.913-2.911-6.866-4.55-10.993-4.55
						c-4.126,0-8.08,1.639-10.992,4.55L4.558,37.284c-6.077,6.075-6.077,15.909,0,21.986l171.138,171.128L4.575,401.505
						c-6.074,6.077-6.074,15.911,0,21.986l32.709,32.719c2.911,2.911,6.865,4.55,10.992,4.55c4.127,0,8.08-1.639,10.994-4.55
						l171.117-171.12l171.118,171.12c2.913,2.911,6.866,4.55,10.993,4.55c4.128,0,8.081-1.639,10.992-4.55l32.709-32.719
						c6.074-6.075,6.074-15.909,0-21.986L285.08,230.397z"/>
				</svg>
			</button>
		</div>
	</div>
</div>

<div class="modalCssMenu">
	<div class="contentModalMenu colorMenu">
		<div class="d-flex justify-content-end">
			<button class="btnModalMenu0 mt-1" onclick="hiddenSlider()">
				<svg fill="#248EFF" class="p-2" height="40px" width="40px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
			 viewBox="0 0 460.775 460.775" xml:space="preserve">
					<path d="M285.08,230.397L456.218,59.27c6.076-6.077,6.076-15.911,0-21.986L423.511,4.565c-2.913-2.911-6.866-4.55-10.992-4.55
						c-4.127,0-8.08,1.639-10.993,4.55l-171.138,171.14L59.25,4.565c-2.913-2.911-6.866-4.55-10.993-4.55
						c-4.126,0-8.08,1.639-10.992,4.55L4.558,37.284c-6.077,6.075-6.077,15.909,0,21.986l171.138,171.128L4.575,401.505
						c-6.074,6.077-6.074,15.911,0,21.986l32.709,32.719c2.911,2.911,6.865,4.55,10.992,4.55c4.127,0,8.08-1.639,10.994-4.55
						l171.117-171.12l171.118,171.12c2.913,2.911,6.866,4.55,10.993,4.55c4.128,0,8.081-1.639,10.992-4.55l32.709-32.719
						c6.074-6.075,6.074-15.909,0-21.986L285.08,230.397z"/>
				</svg>
			</button>
		</div>
<?php if(isLoggedIn()): ?>
			<div class="d-flex justify-content-center align-items-center containerMenuItems">
				<ul class="menuList">
					<li class="menuItems loginRegister mb-5"><a href="users.php" title="">
						<svg width="30px" height="40px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="img-fluid">
						<path d="M14 19.2857L15.8 21L20 17M4 21C4 17.134 7.13401 14 11 14C12.4872 14 13.8662 14.4638 15 15.2547M15 7C15 9.20914 13.2091 11 11 11C8.79086 11 7 9.20914 7 7C7 4.79086 8.79086 3 11 3C13.2091 3 15 4.79086 15 7Z" stroke="#248EFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg><?php echo  $_SESSION['user_name']?></a>
					</li>		
					<li class="menuItems loginRegister mb-5"><a href="#" title="">
						<svg fill="#248EFF" height="30px" width="40px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
							 viewBox="0 0 490 490" xml:space="preserve" class="img-fluid">
						<g>
							<path d="M224.777,305.082H405.12c3.99,0,7.599-2.372,9.181-6.036l74.88-173.406c1.335-3.09,1.024-6.644-0.825-9.457
								c-1.849-2.814-4.989-4.507-8.355-4.507H129.393l-20.676-63.188c-1.345-4.11-5.179-6.891-9.504-6.891H10c-5.523,0-10,4.478-10,10
								c0,5.522,4.477,10,10,10h81.964l77.413,236.595c1.345,4.11,5.18,6.891,9.504,6.891h23.403l-28.482,54.688
								c-3.65-0.958-7.48-1.473-11.428-1.473c-24.841,0-45.051,20.21-45.051,45.052c0,24.843,20.21,45.055,45.051,45.055
								c21.402,0,39.356-15.011,43.916-35.055h176.654c4.561,20.044,22.511,35.055,43.912,35.055c24.845,0,45.058-20.212,45.058-45.055
								c0-24.842-20.213-45.052-45.058-45.052c-21.4,0-39.352,15.009-43.912,35.052H206.29c-2.193-9.639-7.481-18.108-14.766-24.309
								L224.356,306C224.514,305.698,224.653,305.391,224.777,305.082z M266.737,131.675h53.877l-28.801,66.698h-53.877L266.737,131.675z
								 M216.152,198.374h-53.871l28.794-66.698h53.877L216.152,198.374z M313.599,198.374l28.801-66.698h53.873l-28.801,66.698H313.599z
								 M358.835,218.374l-28.805,66.708h-53.873l28.805-66.708H358.835z M283.177,218.374l-28.805,66.708h-53.875l28.804-66.708H283.177z
								 M398.546,285.082h-46.73l28.805-66.708h46.731L398.546,285.082z M435.987,198.374h-46.73l28.801-66.698h46.731L435.987,198.374z
								 M169.292,131.675l-18.975,43.951l-14.381-43.951H169.292z M164.304,218.374h43.213l-24.584,56.934L164.304,218.374z
								 M162.374,428.404c-13.813,0-25.051-11.239-25.051-25.055c0-13.813,11.237-25.052,25.051-25.052
								c13.812,0,25.049,11.238,25.049,25.052C187.423,417.165,176.186,428.404,162.374,428.404z M426.856,378.297
								c13.816,0,25.058,11.238,25.058,25.052c0,13.815-11.241,25.055-25.058,25.055c-13.81,0-25.045-11.239-25.045-25.055
								C401.811,389.536,413.047,378.297,426.856,378.297z"/>
						</g>
						</svg>Purchases</a>
					</li>
					<li class="menuItems loginRegister"><a href="index.php" title="">
					<svg viewBox="0 0 24 24" width="30px" height="40px" fill="#248EFF" xmlns="http://www.w3.org/2000/svg" stroke="#00000">
						<g id="SVGRepo_bgCarrier" stroke-width="0"></g>
						<g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
						</g>
						<g id="SVGRepo_iconCarrier"><path d="M9 20H7C5.89543 20 5 19.1046 5 18V10.9199C5 10.336 5.25513 9.78132 5.69842 9.40136L10.6984 5.11564C11.4474 4.47366 12.5526 4.47366 13.3016 5.11564L18.3016 9.40136C18.7449 9.78132 19 10.336 19 10.9199V18C19 19.1046 18.1046 20 17 20H15M9 20V14C9 13.4477 9.44772 13 10 13H14C14.5523 13 15 13.4477 15 14V20M9 20H15" stroke="#248EFF" stroke-linecap="round" stroke-linejoin="round">
						</path>
					</g>
					</svg>Home</a>
					</li>
					<li class="menuItems mt-5 loginRegister"><a href="offer.php" title="">
						<svg width="30px" height="40px" viewBox="0 0 24 24" fill="#248EFF" xmlns="http://www.w3.org/2000/svg" class="img-fluid">
						<path d="M8 8H8.01M11.5858 4.58579L19.5858 12.5858C20.3668 13.3668 20.3668 14.6332 19.5858 15.4142L15.4142 19.5858C14.6332 20.3668 13.3668 20.3668 12.5858 19.5858L4.58579 11.5858C4.21071 11.2107 4 10.702 4 10.1716V6C4 4.89543 4.89543 4 6 4H10.1716C10.702 4 11.2107 4.21071 11.5858 4.58579Z" stroke="#248EFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg> Offer</a>
					</li>
					<li class="menuItems settings mt-5"><a href="#" title="">
							<svg width="30px" height="40px" viewBox="0 0 24 24" fill="#248EFF" xmlns="http://www.w3.org/2000/svg" class="img-fluid">
							<path fill-rule="evenodd" clip-rule="evenodd" d="M9.99996 2C9.44768 2 8.99996 2.44772 8.99996 3V4.58178C8.30471 4.86318 7.65844 5.23923 7.07704 5.69365L5.70573 4.90193C5.47605 4.76932 5.20309 4.73338 4.94691 4.80202C4.69073 4.87067 4.47232 5.03827 4.33971 5.26795L2.33971 8.73205C2.06357 9.21034 2.22744 9.82193 2.70573 10.0981L4.07654 10.8895C4.02603 11.2528 3.99997 11.6236 3.99997 12C3.99997 12.3764 4.02603 12.7471 4.07654 13.1105L2.70574 13.9019C2.47605 14.0345 2.30846 14.2529 2.23981 14.5091C2.17117 14.7653 2.2071 15.0382 2.33971 15.2679L4.33971 18.732C4.47232 18.9617 4.69074 19.1293 4.94692 19.198C5.2031 19.2666 5.47605 19.2307 5.70574 19.0981L7.07706 18.3063C7.65846 18.7607 8.30472 19.1368 8.99996 19.4182V21C8.99996 21.5523 9.44768 22 9.99996 22H14C14.5522 22 15 21.5523 15 21V19.4182C15.6952 19.1368 16.3415 18.7607 16.9229 18.3063L18.2942 19.0981C18.5239 19.2307 18.7968 19.2666 19.053 19.198C19.3092 19.1293 19.5276 18.9617 19.6602 18.7321L21.6602 15.268C21.7928 15.0383 21.8288 14.7653 21.7601 14.5091C21.6915 14.253 21.5239 14.0345 21.2942 13.9019L19.9234 13.1105C19.9739 12.7472 20 12.3764 20 12C20 11.6236 19.9739 11.2528 19.9234 10.8895L21.2942 10.0981C21.7725 9.82191 21.9364 9.21032 21.6602 8.73203L19.6602 5.26793C19.5276 5.03824 19.3092 4.87065 19.053 4.802C18.7968 4.73336 18.5239 4.76929 18.2942 4.9019L16.9229 5.69364C16.3415 5.23922 15.6952 4.86318 15 4.58178V3C15 2.44772 14.5522 2 14 2H9.99996ZM11 5.28986V4H13V5.28986C13 5.73228 13.2907 6.12211 13.7147 6.24831C14.6258 6.51947 15.4475 7.00198 16.1223 7.64029C16.4436 7.94424 16.9264 8.00099 17.3095 7.77984L18.4282 7.13395L19.4282 8.866L18.3109 9.51107C17.9281 9.73205 17.7358 10.1781 17.8379 10.6081C17.9437 11.0538 18 11.5197 18 12C18 12.4803 17.9437 12.9462 17.8379 13.3919C17.7358 13.8219 17.9281 14.2679 18.3109 14.4889L19.4282 15.134L18.4282 16.866L17.3094 16.2201C16.9264 15.999 16.4436 16.0557 16.1222 16.3597C15.4475 16.998 14.6258 17.4805 13.7147 17.7516C13.2907 17.8778 13 18.2677 13 18.7101V20H11V18.7101C11 18.2677 10.7092 17.8778 10.2852 17.7516C9.37409 17.4805 8.55246 16.998 7.87767 16.3597C7.55635 16.0557 7.07352 15.999 6.69048 16.2201L5.57176 16.866L4.57176 15.134L5.68905 14.4889C6.0718 14.2679 6.26409 13.8219 6.16201 13.3919C6.05621 12.9462 5.99997 12.4803 5.99997 12C5.99997 11.5197 6.0562 11.0538 6.16201 10.6081C6.26409 10.1781 6.07179 9.73207 5.68905 9.51109L4.57176 8.86603L5.57176 7.13398L6.69046 7.77986C7.07351 8.00101 7.55633 7.94425 7.87766 7.6403C8.55245 7.00199 9.37409 6.51948 10.2852 6.24831C10.7092 6.12211 11 5.73228 11 5.28986ZM9.99998 12C9.99998 10.8954 10.8954 10 12 10C13.1046 10 14 10.8954 14 12C14 13.1046 13.1046 14 12 14C10.8954 14 9.99998 13.1046 9.99998 12ZM12 8C9.79084 8 7.99998 9.79086 7.99998 12C7.99998 14.2091 9.79084 16 12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8Z" fill="#248EFF"/>
							</svg>Setting</a>
						</li>			
						<li class="menuItems loginRegister mt-5"><a href="log_out.php" title="">
							<svg width="30px" height="40px" viewBox="0 -0.5 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M11.75 9.874C11.75 10.2882 12.0858 10.624 12.5 10.624C12.9142 10.624 13.25 10.2882 13.25 9.874H11.75ZM13.25 4C13.25 3.58579 12.9142 3.25 12.5 3.25C12.0858 3.25 11.75 3.58579 11.75 4H13.25ZM9.81082 6.66156C10.1878 6.48991 10.3542 6.04515 10.1826 5.66818C10.0109 5.29121 9.56615 5.12478 9.18918 5.29644L9.81082 6.66156ZM5.5 12.16L4.7499 12.1561L4.75005 12.1687L5.5 12.16ZM12.5 19L12.5086 18.25C12.5029 18.25 12.4971 18.25 12.4914 18.25L12.5 19ZM19.5 12.16L20.2501 12.1687L20.25 12.1561L19.5 12.16ZM15.8108 5.29644C15.4338 5.12478 14.9891 5.29121 14.8174 5.66818C14.6458 6.04515 14.8122 6.48991 15.1892 6.66156L15.8108 5.29644ZM13.25 9.874V4H11.75V9.874H13.25ZM9.18918 5.29644C6.49843 6.52171 4.7655 9.19951 4.75001 12.1561L6.24999 12.1639C6.26242 9.79237 7.65246 7.6444 9.81082 6.66156L9.18918 5.29644ZM4.75005 12.1687C4.79935 16.4046 8.27278 19.7986 12.5086 19.75L12.4914 18.25C9.08384 18.2892 6.28961 15.5588 6.24995 12.1513L4.75005 12.1687ZM12.4914 19.75C16.7272 19.7986 20.2007 16.4046 20.2499 12.1687L18.7501 12.1513C18.7104 15.5588 15.9162 18.2892 12.5086 18.25L12.4914 19.75ZM20.25 12.1561C20.2345 9.19951 18.5016 6.52171 15.8108 5.29644L15.1892 6.66156C17.3475 7.6444 18.7376 9.79237 18.75 12.1639L20.25 12.1561Z" fill="#248EFF"/>
						</svg>logout</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
<?php endif; ?>
	<div class="d-flex backgroundSpan bg-dark justify-content-center">
	</div>
<h2 class="text-center mt-5 mb-5" data-aos='zoom-in'>Manage my articles</h2>
<div class="container-fluid menuSales" data-aos='fade-right'>

		<span class="btnSales" onclick="showSalesMenu()">
			<div class="test">
				<h6 class="text-center mt-5 mb-3">See my sales</h6>
					<div class="d-flex justify-content-center hoverSales">
						<svg fill="#000000" width="50px" height="50px" viewBox="0 0 24 24" id="agenda-book" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color"><path id="secondary" d="M21,7H19V9h2Zm0,6H19v2h2ZM15,7H7v4h8Z" style="fill: none; stroke: rgb(44, 169, 188); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path><rect id="primary" x="3" y="3" width="16" height="18" rx="1" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></rect></svg>
					</div>
			</div>
		</span>

		<span class="btnSales" onclick="showaddSalesMenu()">
			<div class="test">
				<h6 class="text-center mt-5 mb-3">Add sales items</h6>
					<div class="d-flex justify-content-center hoverSales">
						<svg fill="#000000" width="50px" height="50px" viewBox="0 0 24 24" id="add-collection" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color"><path id="secondary" d="M7,10h6M10,7v6" style="fill: none; stroke: rgb(44, 169, 188); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path><path id="primary" d="M7,21H20a1,1,0,0,0,1-1V5" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path><rect id="primary-2" data-name="primary" x="3" y="3" width="14" height="14" rx="1" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></rect></svg>
					</div>
			</div>
		</span>

		<span class="btnSales" onclick="showEditSalesMenu()">
			<div class="test">
				<h6 class="text-center mt-5 mb-3">Edit sales items</h6>
					<div class="d-flex justify-content-center hoverSales">
						<svg fill="#000000" width="50px" height="50px" viewBox="0 0 24 24" id="create-note" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color"><path id="secondary" d="M20,4a2.09,2.09,0,0,0-2.95.12L10.17,11,9,15l4-1.17L19.88,7A2.09,2.09,0,0,0,20,4Z" style="fill: none; stroke: rgb(44, 169, 188); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path><path id="primary" d="M12,3H4A1,1,0,0,0,3,4V20a1,1,0,0,0,1,1H20a1,1,0,0,0,1-1V12" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path></svg>
					</div>
			</div>
		</span>
</div>

	<div class="container menuSelected d-flex">
		<div id="seeMySales">
			<div class="d-flex align-items-center formSeeMysales mt-5">
				<form class="ms-5 mb-5">
						<div class="input-group">
						  <select class="form-select designSelect" id="inputGroupSelect04" aria-label="Example select with button addon" name="took">
						    <option selected>Choose...</option>
						    <option value="shoes">Shoes</option>
						    <option value="shirts" >Shirts</option>
						    <option value="pants">Pants</option>
						    <option value="formal" >Formal</option>
						  </select>
				  <button class="btn btn-outline-secondary" type="submit" id="findAnItem">Find</button>
				</div>
				</form>
			</div>
			<div class="container-fluid">
				<!-- spinner while loading -->
				<div id="salesSpinner" style="display:none;text-align:center;margin:16px 0;">
					<div class="spinner-border text-primary" role="status">
					  <span class="visually-hidden">Loading...</span>
					</div>
				</div>
				<table class="table" id=findItemTable>
				  <thead>
				    <tr>
				      <th scope="col" class="sizeTable">id</th>
				      <th scope="col" class="sizeTable">model</th>
				      <th scope="col" class="sizeTable">brand</th>
				      <th scope="col" class="sizeTable">size</th>
				      <th scope="col" class="sizeTable">img</th>
				      <th scope="col" class="sizeTable">price</th>
				    </tr>
				  </thead>
				  <tbody>

				  </tbody>
				</table>
				<!-- pagination controls -->
				<nav aria-label="Sales pagination">
				  <ul class="pagination" id="salesPagination" style="justify-content:center;margin-top:12px"></ul>
				</nav>
			</div>

			<!-- Edit Article Modal -->
			<div class="modal fade" id="editArticleModal" tabindex="-1" aria-labelledby="editArticleModalLabel" aria-hidden="true">
			  <div class="modal-dialog">
			    <div class="modal-content">
			      <div class="modal-header">
			        <h5 class="modal-title" id="editArticleModalLabel">Edit Article</h5>
			        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			      </div>
			      <div class="modal-body">
			        <form id="editArticleForm" enctype="multipart/form-data">
			          <input type="hidden" name="id" id="editArticleId">
			          <div class="mb-3">
			            <label class="form-label">Model</label>
			            <input type="text" class="form-control" name="model" id="editModel">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Brand</label>
			            <input type="text" class="form-control" name="brand" id="editBrand">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Size</label>
			            <input type="text" class="form-control" name="size" id="editSize">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Price</label>
			            <input type="text" class="form-control" name="price" id="editPrice">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Image (leave empty to keep)</label>
			            <input type="file" class="form-control" name="image" id="editImage">
			          </div>
			          <div class="mb-3">
			            <label class="form-label">Description</label>
			            <textarea class="form-control" name="description_Article" id="editDescription"></textarea>
			          </div>
			        </form>
			      </div>
			      <div class="modal-footer">
			        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			        <button type="button" class="btn btn-primary" id="saveEditArticleBtn">Save changes</button>
			      </div>
			    </div>
			  </div>
			</div>
		</div>
		<div id="addItemSales" class="mb-5">
		<form enctype="multipart/form-data" id="creaAddItemms">
			<div class="d-flex container formCreateItems mt-5 mb-5">
				<div class="input-group">
				  <select class="form-select designSelect" id="operator" aria-label="Example select with button addon" name="operator">
				    <option selected>Choose...</option>
				    <option value="shoes">Shoes</option>
				    <option value="shirts" >Shirts</option>
				    <option value="pants">Pants</option>
				    <option value="formal" >Formal</option>
				  </select>
				  <button class="btn btn-outline-secondary" type="submit" id="creaAddItemBtn">-></button>
				</div>
			</div>
			<div class="container-fluid mb-5">
				<div class="d-flex justify-content-evenly">
				  <input type="text" id="brand" name="brand" class="designInput" placeholder=" brand">
				  <input type="text" id="size" name="size" class="designInput" placeholder=" size">
				  <input type="text" id="model" name="model" class="designInput" placeholder=" model">
				  <input type="text" id="price" name="price" class="designInput" placeholder=" price">
				</div>
			</div>
			<div class="container mb-5">
				<div class="container-fluid d-flex justify-content-center align-items-center ">	
					 <input type="file" name="image" value="" placeholder="" id="inputForImg">
					 <label for="inputForImg" class="letterColor styleFile">Add image</label>
				</div>
				<div class="container-fluid d-flex justify-content-center align-items-center mt-5">
					 <img src="" id="imgFI">	
				</div>
			</div>
		<div class="d-flex justify-content-evenly">
			<textarea name='description' class="designInput2" id="description" placeholder=" description"></textarea>
			<textarea name='description_Article' class="designInput2" id="description_Article" placeholder=" description article"></textarea>
		</div>
		</form>
			<div class="container-fluid mt-5 mb-5" id="responseAjax">
			</div>
		</div>
		<div id="editSales">
			<div class="container-fluid formEditSalesItems mt-5">
				<form class="ms-5 mb-5">
						<div class="input-group">
						  <select class="form-select designSelect" id="inputGroupSelect04" aria-label="Example select with button addon" name="itemSelected">
						    <option selected>Choose...</option>
						    <option value="shoes">Shoes</option>
						    <option value="shirts" >Shirts</option>
						    <option value="pants">Pants</option>
						    <option value="formal" >Formal</option>
						  </select>
				  		<button class="btn btn-outline-secondary" type="submit" id="findItemForEdit">look</button>
						</div>
				</form>
				<table class="table table-hover" id="editItemFinder">
				  <thead>
				    <tr>
				      <th scope="col" class="sizeTable">id</th>
				      <th scope="col" class="sizeTable">model</th>
				      <th scope="col" class="sizeTable">brand</th>
				      <th scope="col" class="sizeTable">size</th>
				      <th scope="col" class="sizeTable">img</th>
				      <th scope="col" class="sizeTable">price</th>
				    </tr>
				  </thead>
				  <tbody>

				  </tbody>
				</table>
			</div>
		</div>
	</div>

<footer class="d-flex align-items-center mt-5 bg-dark">
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
<script src="js/sales.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script> AOS.init(); </script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
</body>
</html>