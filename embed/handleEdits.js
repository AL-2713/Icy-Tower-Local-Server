// Custom javascript to edit the user data

var urlParams = new URLSearchParams(window.location.search);
document.querySelector('#addCoins').addEventListener('click', function() {window.open("http://www.ngads.com/profile.php");});


function databaseConnect() {
	
}

if (urlParams.get("fname") && urlParams.get("lname")) {
	localStorage.setItem("fname", urlParams.get("fname"));
	localStorage.setItem("lname", urlParams.get("lname"));
}