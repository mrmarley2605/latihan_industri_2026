<!DOCTYPE html>
<html>
<head>
    <title>Test Popup</title>

    <style>
    
    /* CSS akan letak sini */

    </style>

</head>
<body>
	<button onclick="bukaPopup()">Test Popup</button>
	
	<div class="popup-overlay" id="popup">
    <div class="popup-box">
        <p>Popup berjaya!</p>
        <button onclick="tutupPopup()">OK</button>
    </div>
</div>

    <!-- HTML akan letak sini -->
	<script>
		function bukaPopup(){
			document.getElementById("popup").style.display = "flex";
		}

		function tutupPopup(){
			document.getElementById("popup").style.display = "none";
		}
	</script>

</body>
</html>