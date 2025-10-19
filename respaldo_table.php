<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['creaAddItemms'])) {
	if ($select == 'shoes') {
			$sqlCheckShoes = "SELECT id, shoes_model, shoes_brand, shoes_size FROM shoes WHERE shoes_model = '$model'";
			$resultCheckShoes = $conn->query($sqlCheckShoes);
		if ($resultCheckShoes->num_rows > 0 ) {
				while ($rowshoes = $resultCheckShoes->fetch_assoc()) {
					echo "<tr>";
					echo "<td>" . $rowshoes['id'] . "</td>";
					echo "<td>" . $rowshoes['shoes_model'] . "</td>";
					echo "<td>" . $rowshoes['shoes_brand'] . "</td>";
					echo "<td>" . $rowshoes['shoes_size'] . "</td>";
				    echo "<tr>";
				}
		}
	}
}
?>